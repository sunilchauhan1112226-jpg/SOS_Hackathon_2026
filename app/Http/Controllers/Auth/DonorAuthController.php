<?php

namespace App\Http\Controllers\Auth;

use App\Enums\BloodGroup;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\DonorProfile;
use App\Models\HospitalProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class DonorAuthController extends Controller
{
    public function showLogin()
{
    return view('auth.donor');
}

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if ($user->role !== UserRole::Donor) {
            Auth::logout();
            return back()->withErrors(['email' => 'This account is not a donor account.']);
        }

        if ($user->status === 'pending') {
            Auth::logout();
            return back()->withErrors(['email' => 'Your donor request is awaiting hospital approval.']);
        }

        if ($user->status !== 'active') {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account is not active or was declined.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('donor.dashboard'));
    }

    public function showRegister()
    {
        $hospitals = HospitalProfile::query()
            ->whereHas('user', fn ($q) => $q->where('status', 'active'))
            ->orderBy('hospital_name')
            ->get(['id', 'hospital_name', 'address']);

        $bloodGroups = BloodGroup::cases();

        return view('auth.donor-create', compact('hospitals', 'bloodGroups'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'phone'               => ['required', 'string', 'max:20'],
            'email'               => ['required', 'email', 'max:255', 'unique:users,email'],
            'city'                => ['required', 'string', 'max:100'],
            'blood_group'         => ['required', Rule::enum(BloodGroup::class)],
            'hospital_profile_id' => ['required', 'exists:hospital_profiles,id'],
            'notes'               => ['nullable', 'string', 'max:500'],
            'password'            => ['required', 'confirmed', Password::defaults()],
            'terms'               => ['accepted'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'phone'    => $data['phone'],
                'email'    => $data['email'],
                'city'     => $data['city'],
                'password' => $data['password'],
                'role'     => UserRole::Donor,
                'status'   => 'pending',
            ]);

            $donorProfile = DonorProfile::create([
                'user_id'     => $user->id,
                'blood_group' => $data['blood_group'],
            ]);

            $donorProfile->hospitals()->attach($data['hospital_profile_id'], [
                'relationship_type' => 'affiliated',
                'status'            => 'pending',
                'initiated_by'      => 'donor',
                'notes'             => $data['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('donor.login')
            ->with('success', 'Registration submitted! Once your selected hospital approves your request, you can log in.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('donor.login');
    }
}
