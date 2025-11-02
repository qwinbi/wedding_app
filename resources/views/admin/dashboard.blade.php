@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}!</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Clients -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <span class="text-blue-600 text-2xl">👥</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Clients</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['clients'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Bookings -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <span class="text-green-600 text-2xl">📅</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Bookings</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['bookings'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Pending Bookings -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <span class="text-yellow-600 text-2xl">⏳</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending Bookings</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['pendingBookings'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Photos -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <span class="text-purple-600 text-2xl">📸</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Gallery Photos</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['photos'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Recent Bookings -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Bookings</h3>
                </div>
                <div class="p-6">
                    @forelse($recentBookings as $booking)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                        <div>
                            <p class="font-medium text-gray-900">{{ $booking->client->nama }}</p>
                            <p class="text-sm text-gray-500">{{ $booking->paket_vendor }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                   ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                            <p class="text-sm text-gray-500 mt-1">{{ $booking->tanggal_event->format('M d, Y') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">No recent bookings</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('admin.photos.create') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-rose-300 hover:bg-rose-50 transition duration-200">
                            <span class="text-2xl mr-3">📸</span>
                            <span class="font-medium text-gray-700">Add Photo</span>
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-rose-300 hover:bg-rose-50 transition duration-200">
                            <span class="text-2xl mr-3">📅</span>
                            <span class="font-medium text-gray-700">Manage Bookings</span>
                        </a>
                        <a href="{{ route('admin.clients.index') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-rose-300 hover:bg-rose-50 transition duration-200">
                            <span class="text-2xl mr-3">👥</span>
                            <span class="font-medium text-gray-700">View Clients</span>
                        </a>
                        <a href="{{ route('admin.search') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-rose-300 hover:bg-rose-50 transition duration-200">
                            <span class="text-2xl mr-3">🔍</span>
                            <span class="font-medium text-gray-700">Search</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Box -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Global Search</h3>
            <form action="{{ route('admin.search') }}" method="GET">
                <div class="flex gap-4">
                    <input type="text" name="q" placeholder="Search clients, bookings, photos..." 
                           class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                           value="{{ request('q') }}">
                    <button type="submit" 
                            class="bg-rose-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection