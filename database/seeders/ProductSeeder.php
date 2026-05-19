<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = base_path('../dataset/shoes_dataset_250.csv');

        if (! file_exists($csvPath)) {
            $this->command->error("CSV file not found at: {$csvPath}");

            return;
        }

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle);

        // Map category names to IDs
        $categories = Category::pluck('id', 'name')->toArray();

        // Placeholder images per category
        $categoryImages = [
            'Running' => ['products/running_1.webp', 'products/running_2.webp', 'products/running_3.webp'],
            'Casual' => ['products/casual_1.webp', 'products/casual_2.webp', 'products/casual_3.webp'],
            'Futsal' => ['products/futsal_1.webp', 'products/futsal_2.webp', 'products/futsal_3.webp'],
            'Hiking' => ['products/hiking_1.webp', 'products/hiking_2.webp', 'products/hiking_3.webp'],
            'Training' => ['products/training_1.webp', 'products/training_2.webp', 'products/training_3.webp'],
            'Sandal' => ['products/sandal_1.webp', 'products/sandal_2.webp', 'products/sandal_3.webp'],
        ];

        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 14) {
                continue;
            }

            $data = array_combine($header, $row);

            $categoryName = $data['category'] ?? '';
            $categoryId = $categories[$categoryName] ?? null;

            if (! $categoryId) {
                $this->command->warn("Category not found: {$categoryName}, skipping product {$data['product_id']}");

                continue;
            }

            // Pick a random image for this category
            $images = $categoryImages[$categoryName] ?? ['products/default.webp'];
            $image = $images[array_rand($images)];

            $name = $data['product_name'] ?? 'Unknown';

            Product::create([
                'product_code' => $data['product_id'],
                'name' => $name,
                'slug' => Str::slug($name) . '-' . strtolower($data['product_id']),
                'category_id' => $categoryId,
                'brand' => $data['brand'] ?? '',
                'price' => (int) ($data['price_idr'] ?? 0),
                'gender' => $data['gender'] ?? 'Unisex',
                'upper_material' => $data['upper_material'] ?? null,
                'sole_material' => $data['sole_material'] ?? null,
                'weight_gram' => (int) ($data['weight_gram'] ?? 0),
                'cushioning_level' => $data['cushioning_level'] ?? null,
                'color_options' => $data['color_options'] ?? null,
                'size_range' => $data['size_range'] ?? null,
                'waterproof' => strtolower($data['waterproof'] ?? 'false') === 'true',
                'description' => $data['description'] ?? null,
                'image' => $image,
            ]);

            $count++;
        }

        fclose($handle);

        $this->command->info("Successfully imported {$count} products.");
        $this->command->info('Run `php artisan products:embed` to generate embeddings.');
    }
}
