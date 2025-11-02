@extends('layouts.app')

@section('title', 'Create Booking')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-rose-50 to-pink-100 py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="font-display text-4xl font-bold text-gray-900 mb-4">
                Book Your Wedding
            </h1>
            <p class="text-lg text-gray-600">
                Fill out the form below to start planning your special day
            </p>
        </div>

        <!-- Booking Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('guest.bookings.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Client Information -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6 border-b pb-2">Client Information</h3>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" id="nama" name="nama" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                   value="{{ old('nama') }}" placeholder="Enter your full name">
                            @error('nama')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" id="email" name="email" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                   value="{{ old('email') }}" placeholder="your@email.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nomor_telepon" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" id="nomor_telepon" name="nomor_telepon" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                   value="{{ old('nomor_telepon') }}" placeholder="+62 812-3456-7890">
                            @error('nomor_telepon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">Wedding Location *</label>
                            <input type="text" id="lokasi" name="lokasi" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                   value="{{ old('lokasi') }}" placeholder="City, Venue">
                            @error('lokasi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Wedding Details -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6 border-b pb-2">Wedding Details</h3>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="paket_vendor" class="block text-sm font-medium text-gray-700 mb-2">Package *</label>
                            <select id="paket_vendor" name="paket_vendor" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                <option value="">Select a package</option>
                                @foreach($packages as $package)
                                <option value="{{ $package->name }}" {{ old('paket_vendor') == $package->name ? 'selected' : '' }}>
                                    {{ $package->name }} - {{ $package->formatted_price }}
                                </option>
                                @endforeach
                                <option value="Custom Package" {{ old('paket_vendor') == 'Custom Package' ? 'selected' : '' }}>Custom Package</option>
                            </select>
                            @error('paket_vendor')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tanggal_event" class="block text-sm font-medium text-gray-700 mb-2">Wedding Date *</label>
                            <input type="date" id="tanggal_event" name="tanggal_event" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                   value="{{ old('tanggal_event') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('tanggal_event')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="total_biaya" class="block text-sm font-medium text-gray-700 mb-2">Total Cost *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500">Rp</span>
                                <input type="number" id="total_biaya" name="total_biaya" required 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                       value="{{ old('total_biaya') }}" placeholder="5000000" min="0" step="100000">
                            </div>
                            @error('total_biaya')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Payment Proof -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6 border-b pb-2">Payment Information</h3>
                    
                    <div>
                        <label for="bukti_transfer" class="block text-sm font-medium text-gray-700 mb-2">
                            Payment Proof * (JPEG, PNG, PDF - Max 2MB)
                        </label>
                        <input type="file" id="bukti_transfer" name="bukti_transfer" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                               accept=".jpg,.jpeg,.png,.pdf">
                        @error('bukti_transfer')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">
                            Upload proof of down payment or full payment. We accept bank transfers.
                        </p>
                    </div>
                </div>

                <!-- Additional Notes -->
                <div class="mb-8">
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea id="catatan" name="catatan" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                              placeholder="Any special requests or additional information...">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('guest.dashboard') }}" 
                       class="text-gray-600 hover:text-gray-800 font-semibold flex items-center">
                        ← Back to Home
                    </a>
                    <button type="submit" 
                            class="bg-rose-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200 flex items-center">
                        <span class="mr-2">💍</span>
                        Submit Booking
                    </button>
                </div>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="mt-8 text-center">
            <p class="text-gray-600">
                Need help? Contact us at 
                <a href="https://wa.me/6281234567890" class="text-rose-600 hover:text-rose-700 font-semibold">
                    +62 812-3456-7890
                </a>
            </p>
        </div>
    </div>
</div>
@endsection