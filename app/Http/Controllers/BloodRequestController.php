<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use Illuminate\Http\Request;

class BloodRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'blood_group'   => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'patient_name'  => ['required', 'string', 'max:255'],
            'units'         => ['required', 'integer', 'min:1', 'max:20'],
            'hospital'      => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'urgency'       => ['required', 'in:critical,urgent,scheduled'],
            'notes'         => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $user->bloodRequests()->create([
            ...$validated,
            'status' => 'open',
        ]);

        $user->receiverProfile()->firstOrCreate(
            ['user_id' => $user->id],
            ['address' => $user->city]
        )->increment('total_requests');

        return redirect()
            ->route('request-blood')
            ->with('success', 'Your blood request has been submitted.');
    }
}
