<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = [
            'total_bookings' => $user->bookings()->count(),
            'pending_bookings' => $user->bookings()->where('status', 'pending')->count(),
            'approved_bookings' => $user->bookings()->where('status', 'approved')->count(),
            'total_spent' => $user->bookings()->whereIn('status', ['approved', 'completed'])->sum('total_price'),
        ];

        $recent_bookings = $user->bookings()->with('car')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recent_bookings'));
    }
}
