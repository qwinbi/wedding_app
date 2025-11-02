<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        $packages = \App\Models\Package::where('is_active', true)->get();
        return view('guest.bookings.create', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'lokasi' => 'required|string|max:255',
            'email' => 'required|email',
            'paket_vendor' => 'required|string|max:255',
            'tanggal_event' => 'required|date|after:today',
            'total_biaya' => 'required|numeric|min:0',
            'bukti_transfer' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'catatan' => 'nullable|string',
        ]);

        // Create or find client
        $client = Client::firstOrCreate(
            ['email' => $request->email],
            [
                'nama' => $request->nama,
                'nomor_telepon' => $request->nomor_telepon,
                'lokasi' => $request->lokasi,
            ]
        );

        // Handle file upload
        $filePath = $request->file('bukti_transfer')->store('bookings', 'public');

        // Create booking
        Booking::create([
            'client_id' => $client->id,
            'paket_vendor' => $request->paket_vendor,
            'tanggal_event' => $request->tanggal_event,
            'total_biaya' => $request->total_biaya,
            'bukti_transfer' => basename($filePath),
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        return redirect()->route('guest.dashboard')
            ->with('success', 'Booking submitted successfully. We will contact you soon.');
    }
}