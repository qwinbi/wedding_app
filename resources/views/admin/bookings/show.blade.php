@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Booking Details</h1>
                <p class="text-gray-600">Complete information for this booking</p>
            </div>
            <a href="{{ route('admin.bookings.export-pdf', $booking) }}" 
               class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-200 flex items-center">
                <span class="mr-2">📄</span> Export PDF
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Booking Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Booking Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Package</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->paket_vendor }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Event Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->tanggal_event->format('F d, Y') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                   ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Notes</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->catatan ?: 'No additional notes' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Client Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Client Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->client->nama }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->client->email ?: 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->client->nomor_telepon }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->client->lokasi }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Client Notes</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $booking->client->catatan ?: 'No client notes' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Payment Proof -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Payment Proof</h3>
                    <div class="text-center">
                        <div class="text-6xl mb-4">💳</div>
                        <p class="text-sm text-gray-600 mb-4">Payment proof uploaded by client</p>
                        @if($booking->bukti_transfer)
                        <a href="{{ $booking->bukti_transfer_url }}" target="_blank" 
                           class="inline-block bg-rose-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-rose-700 transition duration-200">
                            View Proof
                        </a>
                        @else
                        <p class="text-sm text-gray-500">No payment proof uploaded</p>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.bookings.edit', $booking) }}" 
                           class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition duration-200 block text-center">
                            Edit Booking
                        </a>
                        <a href="https://wa.me/{{ $booking->client->nomor_telepon }}" target="_blank"
                           class="w-full bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition duration-200 block text-center">
                            Contact Client
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" 
                           class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-700 transition duration-200 block text-center">
                            Back to List
                        </a>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Timeline</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 mt-2 bg-green-500 rounded-full"></div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Booking Created</p>
                                <p class="text-sm text-gray-500">{{ $booking->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-2 h-2 mt-2 bg-gray-300 rounded-full"></div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Event Date</p>
                                <p class="text-sm text-gray-500">{{ $booking->tanggal_event->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection