<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ReceiverProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;

class ReceiverAuthController extends Controller
{
    /* ------------------------------------------------------------------ */
    /*  Email + password                                                    */
    /* ------------------------------------------------------------------ */

    public function showLogin()
    {
        return view('auth.receiver');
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

        if ($user->role !== UserRole::Seeker) {
            Auth::logout();
            return back()->withErrors(['email' => 'This account is not a receiver account.']);
        }

        if ($user->status !== 'active') {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account is not active. Contact support.']);
        }

        ReceiverProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['address' => $user->city]
        );

        $request->session()->regenerate();

        return redirect()->intended(route('receiver.dashboard'));
    }

    public function showRegister()
    {
        return view('auth.receiver-create');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'phone'    => ['required', 'string', 'max:20'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'city'     => ['required', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms'    => ['accepted'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'phone'    => $data['phone'],
                'email'    => $data['email'],
                'city'     => $data['city'],
                'password' => $data['password'],
                'role'     => UserRole::Seeker,
                'status'   => 'active',
            ]);

            ReceiverProfile::create([
                'user_id' => $user->id,
                'address' => $data['city'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('receiver.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('receiver.login');
    }

    /* ------------------------------------------------------------------ */
    /*  Google OAuth                                                        */
    /* ------------------------------------------------------------------ */

    public function redirectToGoogle()
    {
        /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
        $provider = Socialite::driver('google');

        return $provider
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('receiver.login')
                ->withErrors(['email' => 'Google sign-in failed. Please try again.']);
        }

        $email = $googleUser->getEmail();
        if (! $email) {
            return redirect()
                ->route('receiver.login')
                ->withErrors(['email' => 'Google account did not provide an email address.']);
        }

        $user = DB::transaction(function () use ($googleUser, $email) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'              => $googleUser->getName() ?: ($googleUser->getNickname() ?: 'Receiver'),
                    'password'          => str()->random(24),
                    'avatar'            => $googleUser->getAvatar(),
                    'role'              => UserRole::Seeker,
                    'status'            => 'active',
                    'email_verified_at' => now(),
                ]
            );

            if (! $user->avatar && $googleUser->getAvatar()) {
                $user->update(['avatar' => $googleUser->getAvatar()]);
            }

            ReceiverProfile::firstOrCreate(['user_id' => $user->id]);

            return $user;
        });

        return $this->loginSocialUser($request, $user);
    }

    private function loginSocialUser(Request $request, User $user)
    {
        if ($user->role !== UserRole::Seeker) {
            return redirect()
                ->route('receiver.login')
                ->withErrors(['email' => 'This account is not a receiver account.']);
        }

        if (! $user->isActive()) {
            return redirect()
                ->route('receiver.login')
                ->withErrors(['email' => 'Your account is not active. Contact support.']);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('receiver.dashboard'));
    }
}
