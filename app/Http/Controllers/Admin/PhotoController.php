<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function index(): View
    {
        $photos = Photo::latest()->paginate(12);
        return view('admin.photos.index', compact('photos'));
    }

    public function create(): View
    {
        return view('admin.photos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
        ]);

        $imagePath = $request->file('image')->store('photos', 'public');

        Photo::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => basename($imagePath),
            'category' => $request->category,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo uploaded successfully.');
    }

    public function edit(Photo $photo): View
    {
        return view('admin.photos.edit', compact('photo'));
    }

    public function update(Request $request, Photo $photo): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            Storage::disk('public')->delete('photos/' . $photo->image_path);
            
            $imagePath = $request->file('image')->store('photos', 'public');
            $photo->image_path = basename($imagePath);
        }

        $photo->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo updated successfully.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        // Delete image file
        Storage::disk('public')->delete('photos/' . $photo->image_path);
        
        $photo->delete();

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo deleted successfully.');
    }
}