<?php

use App\Http\Controllers\Auth\DonorAuthController;
use App\Http\Controllers\BloodRequestController;
use App\Http\Controllers\DonorHospitalRequestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\ReceiverAuthController;
use App\Http\Controllers\Receiver\ReceiverDashboardController;
use Illuminate\Support\Facades\Route;

/* ---------- Public Pages ---------- */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/blogs', [PageController::class, 'blog'])->name('blog');
Route::get('/blogs/{id}', [PageController::class, 'blogshow'])->name('blog.show');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

/* ---------- Blood Requests ---------- */
Route::get('/request-blood', [PageController::class, 'requestBlood'])->name('request-blood');
Route::post('/request-blood', [BloodRequestController::class, 'store'])
    ->middleware(['auth', 'role:seeker'])
    ->name('request-blood.store');

/* ---------- Receiver Auth & Dashboard ---------- */
Route::get('/receiver-login', [PageController::class, 'receiverLogin'])->name('receiver.login');
Route::get('/receiver-signin', [PageController::class, 'receiverSignin'])->name('receiver.signin');

Route::prefix('receiver')->name('receiver.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [ReceiverAuthController::class, 'showLogin'])->name('auth.login');
        Route::post('login', [ReceiverAuthController::class, 'login'])->name('login.submit');

        Route::get('register', [ReceiverAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [ReceiverAuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware(['auth', 'role:seeker'])->group(function () {
        Route::get('dashboard', [ReceiverDashboardController::class, 'index'])->name('dashboard');
    });

    Route::post('logout', [ReceiverAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

/* ---------- Google OAuth ---------- */
Route::get('auth/google/redirect', [ReceiverAuthController::class, 'redirectToGoogle'])
    ->name('receiver.google.redirect');

Route::get('auth/google/callback', [ReceiverAuthController::class, 'handleGoogleCallback'])
    ->name('receiver.google.callback');

/* ---------- Donor Auth, Dashboard & Hospital Requests ---------- */
Route::prefix('donor')->name('donor.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [DonorAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [DonorAuthController::class, 'login'])->name('login.submit');

        Route::get('register', [DonorAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [DonorAuthController::class, 'register'])->name('register.submit');
    });

    Route::middleware(['auth', 'role:donor'])->group(function () {
        Route::view('dashboard', 'dashboard.donor-dashboard')->name('dashboard');

        Route::get('hospital-request', [DonorHospitalRequestController::class, 'create'])
            ->name('hospital-request.create');
        Route::post('hospital-request', [DonorHospitalRequestController::class, 'store'])
            ->name('hospital-request.store');
    });

    Route::post('logout', [DonorAuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});
