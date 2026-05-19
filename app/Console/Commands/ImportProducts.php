<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportProducts extends Command
{
    protected $signature = 'products:import {file : Path to CSV file} {--embed : Generate embeddings after import}';

    protected $description = 'Import products from a CSV file';

    public function handle(): int
    {
        $filePath = $this->argument('file');

        if (! file_exists($filePath)) {
            $this->error("File tidak ditemukan: {$filePath}");

            return self::FAILURE;
        }

        $handle = fopen($filePath, 'r');
        $header = fgetcsv($handle);

        $categories = Category::pluck('id', 'name')->toArray();
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 14) {
                continue;
            }

            $data = array_combine($header, $row);
            $categoryName = $data['category'] ?? '';
            $categoryId = $categories[$categoryName] ?? null;

            if (! $categoryId) {
                continue;
            }

            $name = $data['product_name'] ?? 'Unknown';

            Product::updateOrCreate(
                ['product_code' => $data['product_id']],
                [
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
                ]
            );

            $count++;
        }

        fclose($handle);
        $this->info("Berhasil import {$count} produk.");

        if ($this->option('embed')) {
            $this->call('products:embed');
        }

        return self::SUCCESS;
    }
}
