<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Photo;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'clients' => Client::count(),
            'bookings' => Booking::count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'confirmedBookings' => Booking::where('status', 'confirmed')->count(),
            'photos' => Photo::count(),
            'packages' => Package::count(),
        ];

        $recentBookings = Booking::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }

    public function search(Request $request): View
    {
        $query = $request->get('q');

        $clients = Client::where('nama', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('nomor_telepon', 'like', "%{$query}%")
            ->get();

        $bookings = Booking::with('client')
            ->whereHas('client', function ($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%");
            })
            ->orWhere('paket_vendor', 'like', "%{$query}%")
            ->get();

        $photos = Photo::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();

        return view('admin.search-results', compact('clients', 'bookings', 'photos', 'query'));
    }
}