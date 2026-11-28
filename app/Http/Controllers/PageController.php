<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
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
            ->withFragment('contact')   // 👈 scrolls user back to the form section
            ->with('success', 'Thank you! We have received your message and will contact you soon.');
    }

    public function requestBlood(): View
    {
        return view('request-blood');
    }

    public function receiverLogin(): View
    {
        return view('auth/receiver');
    }

    public function receiverSignin()
    {
        return view('auth/receiver-create');
    }

    public function blog()
    {
        $latestblogs = Blog::latest()->take(5)->get();
        $blogs = Blog::with('category')->latest()->paginate(6);
        $categories = BlogCategory::all();
        return view('blog', compact('blogs', 'categories', 'latestblogs'));
    }

    public function blogshow($id)
    {
        $latestblogs = Blog::latest()->take(5)->get();
        $categories = BlogCategory::all();
        $blog = Blog::where('id', $id)->firstOrFail();
        return view('blog-show', compact('blog', 'latestblogs', 'categories'));
    }
}
