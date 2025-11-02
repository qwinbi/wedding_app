<?php

namespace Database\Seeders;

use App\Models\Photo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample photos
        $photos = [
            [
                'title' => 'Romantic Beach Wedding',
                'description' => 'Beautiful beach wedding ceremony at sunset',
                'category' => 'beach',
                'is_featured' => true,
            ],
            [
                'title' => 'Traditional Garden Wedding',
                'description' => 'Elegant garden wedding with traditional elements',
                'category' => 'garden',
                'is_featured' => true,
            ],
            [
                'title' => 'Modern Ballroom Wedding',
                'description' => 'Contemporary wedding in luxurious ballroom',
                'category' => 'ballroom',
                'is_featured' => false,
            ],
        ];

        foreach ($photos as $photo) {
            Photo::create($photo);
        }

        // Note: Actual image files would be copied in production
        // For seeding, we're creating records without actual files
    }
}