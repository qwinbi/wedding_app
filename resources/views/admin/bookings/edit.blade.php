@extends('layouts.app')

@section('title', 'Edit Booking')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Booking</h1>
            <p class="text-gray-600">Update booking status and details</p>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Client Info (Readonly) -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Client Information</h4>
                        <p class="text-sm text-gray-600"><strong>Name:</strong> {{ $booking->client->nama }}</p>
                        <p class="text-sm text-gray-600"><strong>Email:</strong> {{ $booking->client->email ?: 'Not provided' }}</p>
                        <p class="text-sm text-gray-600"><strong>Phone:</strong> {{ $booking->client->nomor_telepon }}</p>
                    </div>

                    <!-- Booking Details (Readonly) -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Booking Details</h4>
                        <p class="text-sm text-gray-600"><strong>Package:</strong> {{ $booking->paket_vendor }}</p>
                        <p class="text-sm text-gray-600"><strong>Event Date:</strong> {{ $booking->tanggal_event->format('F d, Y') }}</p>
                        <p class="text-sm text-gray-600"><strong>Total Amount:</strong> Rp {{ number_format($booking->total_biaya, 0, ',', '.') }}</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                        <select id="status" name="status" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Admin Notes</label>
                        <textarea id="catatan" name="catatan" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                  placeholder="Add any notes or comments...">{{ old('catatan', $booking->catatan) }}</textarea>
                        @error('catatan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-between items-center pt-6 mt-6 border-t">
                    <a href="{{ route('admin.bookings.show', $booking) }}" 
                       class="text-gray-600 hover:text-gray-800 font-semibold flex items-center">
                        ← Back to Details
                    </a>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.bookings.index') }}" 
                           class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-400 transition duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="bg-rose-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                            Update Booking
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection