@extends('layouts.app')

@section('title', 'Edit Photo')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Photo</h1>
            <p class="text-gray-600">Update photo details</p>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.photos.update', $photo) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Current Photo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Photo</label>
                        <div class="bg-gray-100 rounded-lg p-4 text-center">
                            <div class="text-6xl mb-4">📸</div>
                            <p class="text-sm text-gray-600">Photo: {{ $photo->title }}</p>
                        </div>
                    </div>

                    <!-- New Photo Upload -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">New Photo (Optional)</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-rose-400 transition duration-200">
                            <div class="text-4xl mb-4 text-gray-400">🔄</div>
                            <p class="text-gray-600 mb-2">Upload new photo to replace current one</p>
                            <p class="text-sm text-gray-500">JPEG, PNG, JPG, GIF (Max: 2MB)</p>
                            <input type="file" id="image" name="image" 
                                   class="hidden" accept="image/*">
                            <button type="button" onclick="document.getElementById('image').click()" 
                                    class="mt-4 bg-gray-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-700 transition duration-200">
                                Choose New File
                            </button>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" id="title" name="title" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                               value="{{ old('title', $photo->title) }}" placeholder="Enter photo title">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                  placeholder="Describe this photo...">{{ old('description', $photo->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                        <select id="category" name="category" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            <option value="">Select a category</option>
                            <option value="wedding" {{ old('category', $photo->category) == 'wedding' ? 'selected' : '' }}>Wedding</option>
                            <option value="engagement" {{ old('category', $photo->category) == 'engagement' ? 'selected' : '' }}>Engagement</option>
                            <option value="pre-wedding" {{ old('category', $photo->category) == 'pre-wedding' ? 'selected' : '' }}>Pre-Wedding</option>
                            <option value="reception" {{ old('category', $photo->category) == 'reception' ? 'selected' : '' }}>Reception</option>
                            <option value="ceremony" {{ old('category', $photo->category) == 'ceremony' ? 'selected' : '' }}>Ceremony</option>
                            <option value="portrait" {{ old('category', $photo->category) == 'portrait' ? 'selected' : '' }}>Portrait</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Featured -->
                    <div class="flex items-center">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                               class="h-4 w-4 text-rose-600 focus:ring-rose-500 border-gray-300 rounded"
                               {{ old('is_featured', $photo->is_featured) ? 'checked' : '' }}>
                        <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                            Mark as featured photo
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-between items-center pt-6 mt-6 border-t">
                    <a href="{{ route('admin.photos.index') }}" 
                       class="text-gray-600 hover:text-gray-800 font-semibold flex items-center">
                        ← Back to Photos
                    </a>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.photos.index') }}" 
                           class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-400 transition duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="bg-rose-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                            Update Photo
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection