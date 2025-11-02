<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'category',
        'is_featured',
    ];

    public function getImageUrlAttribute(): string
    {
        return asset('storage/photos/' . $this->image_path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return asset('storage/photos/thumbnails/' . $this->image_path);
    }
}