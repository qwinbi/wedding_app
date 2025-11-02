@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-rose-600 to-pink-600 text-white py-20">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-display text-5xl md:text-6xl font-bold mb-6">
            Your Dream Wedding Starts Here
        </h1>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Capture every magical moment with our professional wedding photography and planning services
        </p>
        <div class="space-x-4">
            <a href="{{ route('guest.bookings.create') }}" 
               class="bg-white text-rose-600 px-8 py-3 rounded-lg font-semibold hover:bg-rose-50 transition duration-200">
                Book Now
            </a>
            <a href="{{ route('guest.gallery') }}" 
               class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-rose-600 transition duration-200">
                View Gallery
            </a>
        </div>
    </div>
</section>

<!-- Featured Photos -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Featured Gallery
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Discover our collection of beautiful wedding moments captured with love and expertise
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @forelse($featuredPhotos as $photo)
            <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="aspect-w-4 aspect-h-3 bg-gray-200">
                    <div class="w-full h-64 bg-gradient-to-br from-rose-100 to-pink-200 flex items-center justify-center">
                        <span class="text-6xl">📸</span>
                    </div>
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition duration-300 flex items-center justify-center">
                    <div class="text-white opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition duration-300 text-center">
                        <h3 class="font-semibold text-lg">{{ $photo->title }}</h3>
                        <p class="text-sm">{{ $photo->category }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <div class="text-6xl mb-4">📷</div>
                <h3 class="text-xl font-semibold text-gray-600">No photos available yet</h3>
                <p class="text-gray-500">Check back later for our beautiful wedding gallery</p>
            </div>
            @endforelse
        </div>

        <div class="text-center">
            <a href="{{ route('guest.gallery') }}" 
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-rose-600 hover:bg-rose-700 transition duration-200">
                View Full Gallery
            </a>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Wedding Packages
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Choose the perfect package for your special day
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($packages as $package)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <div class="p-6">
                    <h3 class="text-2xl font-display font-semibold text-gray-900 mb-2">{{ $package->name }}</h3>
                    <div class="text-3xl font-bold text-rose-600 mb-4">{{ $package->formatted_price }}</div>
                    <p class="text-gray-600 mb-6">{{ $package->description }}</p>
                    
                    @if($package->features)
                    <ul class="space-y-2 mb-6">
                        @foreach(array_slice($package->features, 0, 4) as $feature)
                        <li class="flex items-center text-sm text-gray-600">
                            <span class="text-rose-500 mr-2">✓</span> {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <a href="{{ route('guest.bookings.create') }}" 
                       class="block w-full bg-rose-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                        Book This Package
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <div class="text-6xl mb-4">💍</div>
                <h3 class="text-xl font-semibold text-gray-600">No packages available yet</h3>
                <p class="text-gray-500">We're preparing amazing packages for you</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Recent Events -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Recent Events
            </h2>
            <p class="text-lg text-gray-600">Beautiful weddings we've been part of</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($recentBookings as $booking)
            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900">{{ $booking->client->nama }}</h3>
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Confirmed</span>
                </div>
                <p class="text-gray-600 text-sm mb-2">{{ $booking->paket_vendor }}</p>
                <p class="text-gray-500 text-sm">{{ $booking->tanggal_event->format('M d, Y') }}</p>
            </div>
            @empty
            <div class="col-span-3 text-center py-8">
                <p class="text-gray-500">No recent events to display</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-rose-600 text-white">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl md:text-4xl font-bold mb-4">
            Ready to Create Magic?
        </h2>
        <p class="text-xl mb-8 opacity-90">
            Let's work together to make your wedding day unforgettable
        </p>
        <div class="space-x-4">
            <a href="{{ route('guest.bookings.create') }}" 
               class="bg-white text-rose-600 px-8 py-3 rounded-lg font-semibold hover:bg-rose-50 transition duration-200">
                Start Planning
            </a>
            <a href="https://wa.me/6281234567890" 
               class="border-2 border-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-rose-600 transition duration-200">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection