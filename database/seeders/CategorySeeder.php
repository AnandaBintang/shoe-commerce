<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Running',
                'description' => 'Sepatu lari untuk berbagai medan dan jarak, dari sprint hingga marathon.',
                'image' => 'categories/running.webp',
            ],
            [
                'name' => 'Casual',
                'description' => 'Sneaker kasual untuk gaya sehari-hari dan street fashion.',
                'image' => 'categories/casual.webp',
            ],
            [
                'name' => 'Futsal',
                'description' => 'Sepatu futsal dengan sol non-marking untuk permainan indoor.',
                'image' => 'categories/futsal.webp',
            ],
            [
                'name' => 'Hiking',
                'description' => 'Sepatu hiking tahan lama untuk trekking dan pendakian.',
                'image' => 'categories/hiking.webp',
            ],
            [
                'name' => 'Training',
                'description' => 'Sepatu latihan untuk gym, CrossFit, dan latihan fungsional.',
                'image' => 'categories/training.webp',
            ],
            [
                'name' => 'Sandal',
                'description' => 'Sandal olahraga dan recovery untuk pemulihan dan kasual.',
                'image' => 'categories/sandal.webp',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'image' => $category['image'],
            ]);
        }
    }
}
