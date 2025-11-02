@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="min-h-screen bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="font-display text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Search Results
            </h1>
            <p class="text-lg text-gray-600">
                Results for: "<span class="font-semibold">{{ $query }}</span>"
            </p>
        </div>

        <!-- Search Form -->
        <form action="{{ route('guest.search') }}" method="GET" class="mb-8">
            <div class="flex gap-4">
                <input type="text" name="q" placeholder="Search photos and packages..." 
                       class="flex-1 px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                       value="{{ $query }}">
                <button type="submit" 
                        class="bg-rose-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                    Search
                </button>
            </div>
        </form>

        <!-- Results -->
        <div class="space-y-12">
            <!-- Photos Results -->
            @if($photos->count() > 0)
            <section>
                <h2 class="text-2xl font-semibold text-gray-900 mb-6">Photos ({{ $photos->count() }})</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($photos as $photo)
                    <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-xl transition duration-300">
                        <div class="aspect-w-1 aspect-h-1 bg-gradient-to-br from-rose-100 to-pink-200 h-64 flex items-center justify-center">
                            <span class="text-5xl">📸</span>
                        </div>
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition duration-300 flex items-end">
                            <div class="p-4 transform translate-y-4 group-hover:translate-y-0 transition duration-300">
                                <h3 class="text-white font-semibold">{{ $photo->title }}</h3>
                                <p class="text-rose-200 text-sm">{{ $photo->category }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- Packages Results -->
            @if($packages->count() > 0)
            <section>
                <h2 class="text-2xl font-semibold text-gray-900 mb-6">Packages ({{ $packages->count() }})</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($packages as $package)
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $package->name }}</h3>
                        <div class="text-2xl font-bold text-rose-600 mb-3">{{ $package->formatted_price }}</div>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($package->description, 100) }}</p>
                        <a href="{{ route('guest.bookings.create') }}?package={{ urlencode($package->name) }}" 
                           class="inline-block bg-rose-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-rose-700 transition duration-200">
                            Book Now
                        </a>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- No Results -->
            @if($photos->count() == 0 && $packages->count() == 0)
            <div class="text-center py-16">
                <div class="text-8xl mb-6">🔍</div>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No Results Found</h3>
                <p class="text-gray-500 mb-8">Try different keywords or browse our gallery and packages.</p>
                <div class="space-x-4">
                    <a href="{{ route('guest.gallery') }}" 
                       class="inline-block bg-rose-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                        Browse Gallery
                    </a>
                    <a href="{{ route('guest.packages') }}" 
                       class="inline-block border border-rose-600 text-rose-600 px-6 py-3 rounded-lg font-semibold hover:bg-rose-50 transition duration-200">
                        View Packages
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection