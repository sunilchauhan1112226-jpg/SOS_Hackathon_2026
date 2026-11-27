<?php

namespace App\Http\Controllers;

use App\Models\ContactLifeLink;
use Illuminate\Http\Request;

class ContactLifeLinkController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'email'   => 'nullable|email|max:255',
            'subject' => 'required|in:request,donate,campaign,other',
            'message' => 'required|string',
        ]);

        ContactLifeLink::create($validated);

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
