@extends('layouts.app')

@section('title', 'Manage Photos')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Photo Gallery</h1>
                <p class="text-gray-600">Manage your wedding photo collection</p>
            </div>
            <a href="{{ route('admin.photos.create') }}" 
               class="bg-rose-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200 flex items-center">
                <span class="mr-2">+</span> Upload Photo
            </a>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form action="{{ route('admin.search') }}" method="GET" class="flex gap-4">
                <input type="text" name="q" placeholder="Search photos..." 
                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                       value="{{ request('q') }}">
                <button type="submit" 
                        class="bg-rose-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                    Search
                </button>
            </form>
        </div>

        <!-- Photos Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($photos as $photo)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <!-- Photo Placeholder -->
                <div class="aspect-w-4 aspect-h-3 bg-gradient-to-br from-rose-100 to-pink-200 h-48 flex items-center justify-center">
                    <span class="text-4xl">📸</span>
                </div>
                
                <!-- Photo Info -->
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1 truncate">{{ $photo->title }}</h3>
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                        <span class="bg-rose-100 text-rose-800 px-2 py-1 rounded-full text-xs">{{ $photo->category }}</span>
                        @if($photo->is_featured)
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Featured</span>
                        @endif
                    </div>
                    @if($photo->description)
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $photo->description }}</p>
                    @endif
                    
                    <!-- Actions -->
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-400">{{ $photo->created_at->format('M d, Y') }}</span>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.photos.edit', $photo) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                            <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this photo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16">
                <div class="text-8xl mb-6">📷</div>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No Photos Yet</h3>
                <p class="text-gray-500 mb-8">Start building your wedding gallery by uploading some beautiful photos.</p>
                <a href="{{ route('admin.photos.create') }}" 
                   class="bg-rose-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                    Upload Your First Photo
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($photos->hasPages())
        <div class="mt-8">
            {{ $photos->links() }}
        </div>
        @endif
    </div>
</div>
@endsection