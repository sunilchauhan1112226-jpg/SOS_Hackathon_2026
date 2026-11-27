<?php

namespace App\Http\Controllers;

use App\Models\ContactLifeLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('welcome');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('welcome');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'string', 'max:20'],
            'email'   => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'in:request,donate,campaign,other'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactLifeLink::create($data);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! We have received your message and will contact you soon.');
    }

    public function requestBlood(): View
    {
        return view('request-blood');
    }
}


