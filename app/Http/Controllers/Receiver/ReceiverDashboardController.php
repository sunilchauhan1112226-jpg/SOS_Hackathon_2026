<?php

namespace App\Http\Controllers\Receiver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReceiverDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total'     => $user->bloodRequests()->count(),
            'pending'   => $user->bloodRequests()->where('status', 'pending')->count(),
            'matched'   => $user->bloodRequests()->where('status', 'matched')->count(),
            'fulfilled' => $user->bloodRequests()->where('status', 'fulfilled')->count(),
        ];

        $recentRequests = $user->bloodRequests()
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard/receiver-dashboard', compact('user', 'stats', 'recentRequests'));
    }
}
