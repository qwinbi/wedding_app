<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Package;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $featuredPhotos = Photo::where('is_featured', true)->take(6)->get();
        $packages = Package::where('is_active', true)->get();
        $recentBookings = Booking::with('client')
            ->where('status', 'confirmed')
            ->latest()
            ->take(3)
            ->get();

        return view('guest.dashboard', compact('featuredPhotos', 'packages', 'recentBookings'));
    }

    public function gallery(): View
    {
        $photos = Photo::latest()->paginate(12);
        return view('guest.gallery', compact('photos'));
    }

    public function packages(): View
    {
        $packages = Package::where('is_active', true)->get();
        return view('guest.packages', compact('packages'));
    }

    public function about(): View
    {
        return view('guest.about');
    }

    public function search(Request $request): View
    {
        $query = $request->get('q');

        $photos = Photo::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();

        $packages = Package::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->get();

        return view('guest.search-results', compact('photos', 'packages', 'query'));
    }
}