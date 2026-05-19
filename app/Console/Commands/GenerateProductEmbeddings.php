<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\GeminiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateProductEmbeddings extends Command
{
    protected $signature = 'products:embed
        {--id= : Generate embedding for a specific product ID}
        {--force : Regenerate embeddings even if they already exist}';

    protected $description = 'Generate vector embeddings for products using Gemini API';

    public function handle(GeminiService $geminiService): int
    {
        $query = Product::with('category');

        if ($id = $this->option('id')) {
            $query->where('id', $id);
        }

        if (! $this->option('force')) {
            $query->whereNull('embedding');
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            $this->info('Tidak ada produk yang perlu di-embed.');

            return self::SUCCESS;
        }

        $this->info("Memproses {$products->count()} produk...");
        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        $successCount = 0;
        $errorCount = 0;

        foreach ($products as $product) {
            try {
                $text = $product->getEmbeddingText();
                $embedding = $geminiService->generateEmbedding($text);

                if (! empty($embedding)) {
                    $vectorString = '[' . implode(',', $embedding) . ']';
                    DB::statement(
                        'UPDATE products SET embedding = ? WHERE id = ?',
                        [$vectorString, $product->id]
                    );
                    $successCount++;
                }

                // Rate limiting: ~1500 RPM for Gemini free tier
                usleep(50000); // 50ms delay between requests

            } catch (\Throwable $e) {
                $errorCount++;
                $this->newLine();
                $this->error("Error pada produk #{$product->id} ({$product->name}): {$e->getMessage()}");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Selesai! Berhasil: {$successCount}, Gagal: {$errorCount}");

        return $errorCount > 0 ? self::FAILURE : self::SUCCESS;
    }
}
