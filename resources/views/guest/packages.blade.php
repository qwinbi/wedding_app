@extends('layouts.app')

@section('title', 'Packages')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-rose-50 to-pink-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="font-display text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Wedding Packages
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Choose the perfect package that matches your vision and budget. 
                Each package is designed to make your special day unforgettable.
            </p>
        </div>

        <!-- Packages Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
            @forelse($packages as $package)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                <!-- Popular Badge -->
                @if($package->name === 'Premium Wedding')
                <div class="bg-rose-500 text-white text-center py-2">
                    <span class="font-semibold">Most Popular</span>
                </div>
                @endif
                
                <div class="p-8">
                    <h3 class="text-2xl font-display font-bold text-gray-900 mb-4">{{ $package->name }}</h3>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-rose-600">{{ $package->formatted_price }}</span>
                        <span class="text-gray-500">/package</span>
                    </div>
                    
                    <p class="text-gray-600 mb-6 leading-relaxed">{{ $package->description }}</p>
                    
                    @if($package->features)
                    <ul class="space-y-3 mb-8">
                        @foreach($package->features as $feature)
                        <li class="flex items-start">
                            <span class="text-rose-500 mt-1 mr-3 flex-shrink-0">✓</span>
                            <span class="text-gray-700">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <a href="{{ route('guest.bookings.create') }}?package={{ urlencode($package->name) }}" 
                       class="block w-full bg-rose-600 text-white text-center py-4 rounded-lg font-semibold hover:bg-rose-700 transition duration-200 transform hover:scale-105">
                        Choose Package
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16">
                <div class="text-8xl mb-6">💍</div>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">Packages Coming Soon</h3>
                <p class="text-gray-500 mb-8">We're crafting amazing wedding packages for you.</p>
                <a href="{{ route('guest.dashboard') }}" class="text-rose-600 hover:text-rose-700 font-semibold">
                    ← Back to Home
                </a>
            </div>
            @endforelse
        </div>

        <!-- Additional Info -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-12">
            <h2 class="font-display text-3xl font-bold text-center text-gray-900 mb-8">
                Custom Packages Available
            </h2>
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <p class="text-gray-600 mb-6 text-lg">
                        Don't see exactly what you're looking for? We understand that every wedding is unique. 
                        Let us create a custom package tailored specifically to your needs and vision.
                    </p>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-center">
                            <span class="text-rose-500 mr-3">🎨</span>
                            Custom photography sessions
                        </li>
                        <li class="flex items-center">
                            <span class="text-rose-500 mr-3">📅</span>
                            Flexible scheduling options
                        </li>
                        <li class="flex items-center">
                            <span class="text-rose-500 mr-3">💫</span>
                            Personalized wedding planning
                        </li>
                    </ul>
                </div>
                <div class="text-center">
                    <a href="https://wa.me/6281234567890" 
                       class="inline-flex items-center px-8 py-4 bg-green-500 text-white rounded-lg font-semibold hover:bg-green-600 transition duration-200">
                        <span class="mr-2">💬</span>
                        Contact Us on WhatsApp
                    </a>
                    <p class="text-gray-500 mt-4 text-sm">
                        We'll respond within 24 hours to discuss your dream wedding
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection