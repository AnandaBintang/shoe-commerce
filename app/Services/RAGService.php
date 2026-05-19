<?php

namespace App\Services;

use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\ChatbotLogRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RAGService
{
    public function __construct(
        private GeminiService $geminiService,
        private GroqService $groqService,
        private VectorSearchService $vectorSearchService,
        private ContextClassifierService $classifierService,
        private CategoryRepositoryInterface $categoryRepository,
        private ChatbotLogRepositoryInterface $chatbotLogRepository,
    ) {}

    /**
     * Process a user query through the full RAG pipeline.
     *
     * @return array{response: string, products: array, classifications: array, noise_ratio: float, response_time_ms: int}
     */
    public function query(string $userQuery, int $topK = 5, ?int $userId = null, ?string $sessionId = null, array $chatHistory = []): array
    {
        $startTime = microtime(true);

        try {
            // Step 1: Rewrite query based on chat history
            try {
                $standaloneQuery = $this->geminiService->generateStandaloneQuery($userQuery, $chatHistory);
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), '429') || str_contains(strtolower($e->getMessage()), 'quota')) {
                    $standaloneQuery = $this->groqService->generateStandaloneQuery($userQuery, $chatHistory);
                } else {
                    $standaloneQuery = $userQuery;
                }
            }

            // Step 2: Extract intent and constraints from standalone query
            try {
                $constraints = $this->geminiService->extractConstraints($standaloneQuery);
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), '429') || str_contains(strtolower($e->getMessage()), 'quota')) {
                    Log::warning('Gemini API limit reached. Falling back to Groq for constraint extraction.');
                    $constraints = $this->groqService->extractConstraints($standaloneQuery);
                } else {
                    $constraints = ['refined_query' => $standaloneQuery];
                }
            }
            $refinedQuery = $constraints['refined_query'] ?? $standaloneQuery;

            // Step 3: Resolve category ID if category_slug is provided
            $categoryId = null;
            if (! empty($constraints['category_slug'])) {
                $categoryId = $this->categoryRepository->findIdBySlug($constraints['category_slug']);
            }

            // Step 4: Generate embedding for the refined query
            $queryEmbedding = $this->geminiService->generateEmbedding($refinedQuery);

            // Step 5: Retrieve top-k similar products with SQL filters
            $products = $this->vectorSearchService->searchWithFilters(
                embedding: $queryEmbedding,
                topK: $topK,
                categoryId: $categoryId,
                brand: $constraints['brand'] ?? null,
                maxPrice: $constraints['max_price'] ?? null,
                sortBy: $constraints['sort_by'] ?? 'relevance'
            );

            // Step 6: Classify relevance
            $classification = $this->classifierService->classify($products, $topK);

            // Step 7: Build context from retrieved products
            $context = $this->buildContext($products);

            // Step 8: Build system prompt with context
            $systemPrompt = str_replace(
                '{retrieved_products}',
                $context,
                config('gemini.system_prompt')
            );

            // Step 9: Generate AI response
            try {
                $response = $this->geminiService->chatCompletion($systemPrompt, $userQuery, $chatHistory);
                $usedModel = config('gemini.chat_model');
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), '429') || str_contains(strtolower($e->getMessage()), 'quota')) {
                    Log::warning('Gemini API limit reached. Falling back to Groq for chat completion.');
                    $response = $this->groqService->chatCompletion($systemPrompt, $userQuery, $chatHistory);
                    $usedModel = config('services.groq.model', 'llama-3.1-8b-instant').' (Groq Fallback)';
                } else {
                    throw $e;
                }
            }

            $responseTimeMs = (int) ((microtime(true) - $startTime) * 1000);

            // Step 10: Log the interaction
            $this->logInteraction(
                userId: $userId,
                sessionId: $sessionId,
                query: $userQuery,
                topK: $topK,
                products: $products,
                classifications: $classification['classifications'],
                noiseRatio: $classification['noise_ratio'],
                response: $response,
                responseTimeMs: $responseTimeMs,
                usedModel: $usedModel
            );

            return [
                'response' => $response,
                'products' => $products->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'brand' => $p->brand,
                    'price' => $p->price,
                    'formatted_price' => $p->formatted_price,
                    'image' => $p->image,
                    'category' => $p->category?->name,
                    'distance' => round($p->distance ?? 0, 4),
                ])->toArray(),
                'classifications' => $classification['classifications'],
                'noise_ratio' => $classification['noise_ratio'],
                'response_time_ms' => $responseTimeMs,
            ];
        } catch (\Throwable $e) {
            Log::error('RAG pipeline error', [
                'query' => $userQuery,
                'error' => $e->getMessage(),
            ]);

            $responseTimeMs = (int) ((microtime(true) - $startTime) * 1000);

            return [
                'response' => 'Maaf, terjadi kesalahan saat memproses pertanyaan Anda. Silakan coba lagi.',
                'products' => [],
                'classifications' => [],
                'noise_ratio' => 0,
                'response_time_ms' => $responseTimeMs,
            ];
        }
    }

    /**
     * Build context string from retrieved products.
     */
    private function buildContext($products): string
    {
        if ($products->isEmpty()) {
            return 'Tidak ada produk yang ditemukan dalam database.';
        }

        $context = '';
        foreach ($products as $index => $product) {
            $num = $index + 1;
            $price = number_format($product->price, 0, ',', '.');

            $context .= "{$num}. [{$product->product_code}] {$product->name}\n";
            $context .= "- Kategori: {$product->category->name} | Brand: {$product->brand}\n";
            $context .= "- Harga: Rp{$price}\n";

            // Only add essential attributes to save token space
            $specs = [];
            if ($product->weight_gram) {
                $specs[] = "Berat: {$product->weight_gram}g";
            }
            if ($product->cushioning_level) {
                $specs[] = "Bantalan: {$product->cushioning_level}";
            }
            if ($product->sole_material) {
                $specs[] = "Sol: {$product->sole_material}";
            }
            if ($product->waterproof) {
                $specs[] = 'Waterproof: Ya';
            }

            if (! empty($specs)) {
                $context .= '- Spesifikasi: '.implode(' | ', $specs)."\n";
            }

            if ($product->description) {
                // Truncate description to save tokens
                $desc = Str::limit($product->description, 150);
                $context .= "- Desc: {$desc}\n";
            }
            $context .= "\n";
        }

        return $context;
    }

    /**
     * Log chatbot interaction.
     */
    private function logInteraction(
        ?int $userId,
        ?string $sessionId,
        string $query,
        int $topK,
        $products,
        array $classifications,
        float $noiseRatio,
        string $response,
        int $responseTimeMs,
        ?string $usedModel = null,
    ): void {
        $this->chatbotLogRepository->create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'query' => $query,
            'top_k' => $topK,
            'retrieved_products' => $products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'distance' => round($p->distance ?? 0, 4),
            ])->toArray(),
            'relevance_classifications' => $classifications,
            'noise_ratio' => $noiseRatio,
            'response' => $response,
            'response_time_ms' => $responseTimeMs,
            'embedding_model' => config('gemini.embedding_model'),
            'chat_model' => $usedModel ?? config('gemini.chat_model'),
        ]);
    }
}
