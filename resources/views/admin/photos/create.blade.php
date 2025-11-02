@extends('layouts.app')

@section('title', 'Upload Photo')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Upload New Photo</h1>
            <p class="text-gray-600">Add a new photo to your wedding gallery</p>
        </div>

        <!-- Upload Form -->
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.photos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Photo Upload -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Photo *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-rose-400 transition duration-200">
                            <div class="text-4xl mb-4 text-gray-400">📸</div>
                            <p class="text-gray-600 mb-2">Click to upload or drag and drop</p>
                            <p class="text-sm text-gray-500">JPEG, PNG, JPG, GIF (Max: 2MB)</p>
                            <input type="file" id="image" name="image" required 
                                   class="hidden" accept="image/*">
                            <button type="button" onclick="document.getElementById('image').click()" 
                                    class="mt-4 bg-rose-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                                Choose File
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
                               value="{{ old('title') }}" placeholder="Enter photo title">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent"
                                  placeholder="Describe this photo...">{{ old('description') }}</textarea>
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
                            <option value="wedding" {{ old('category') == 'wedding' ? 'selected' : '' }}>Wedding</option>
                            <option value="engagement" {{ old('category') == 'engagement' ? 'selected' : '' }}>Engagement</option>
                            <option value="pre-wedding" {{ old('category') == 'pre-wedding' ? 'selected' : '' }}>Pre-Wedding</option>
                            <option value="reception" {{ old('category') == 'reception' ? 'selected' : '' }}>Reception</option>
                            <option value="ceremony" {{ old('category') == 'ceremony' ? 'selected' : '' }}>Ceremony</option>
                            <option value="portrait" {{ old('category') == 'portrait' ? 'selected' : '' }}>Portrait</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Featured -->
                    <div class="flex items-center">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" 
                               class="h-4 w-4 text-rose-600 focus:ring-rose-500 border-gray-300 rounded"
                               {{ old('is_featured') ? 'checked' : '' }}>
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
                    <button type="submit" 
                            class="bg-rose-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-rose-700 transition duration-200">
                        Upload Photo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview image functionality
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewArea = document.querySelector('.border-dashed');
                previewArea.innerHTML = `
                    <div class="text-center">
                        <img src="${e.target.result}" alt="Preview" class="mx-auto max-h-48 rounded-lg mb-4">
                        <p class="text-sm text-gray-600">${file.name}</p>
                    </div>
                `;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection