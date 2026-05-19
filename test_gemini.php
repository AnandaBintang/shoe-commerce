<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$gemini = app(\App\Services\GeminiService::class);
$query = "Sepatu futsal dibawah 500k";

$constraints = $gemini->extractConstraints($query);
print_r($constraints);

$vectorService = app(\App\Services\VectorSearchService::class);
$products = $vectorService->searchWithFilters(
    $gemini->generateEmbedding($constraints['refined_query'] ?? $query),
    5,
    \App\Models\Category::where('slug', $constraints['category_slug'] ?? '')->value('id'),
    $constraints['brand'] ?? null,
    $constraints['max_price'] ?? null
);

// We don't need buildContext, just let the RAGService do it!
$rag = app(\App\Services\RAGService::class);
$res = $rag->query($query, 5);
print_r($res);
