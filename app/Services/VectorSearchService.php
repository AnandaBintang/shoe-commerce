<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VectorSearchService
{
    /**
     * Search for similar products using pgvector cosine distance.
     *
     * @param  array<float>  $embedding
     * @return Collection<int, Product>
     */
    public function searchSimilar(array $embedding, int $topK = 5): Collection
    {
        $vectorString = '[' . implode(',', $embedding) . ']';

        $products = Product::select('products.*')
            ->selectRaw("(embedding <=> ?) AS distance", [$vectorString])
            ->whereNotNull('embedding')
            ->orderBy('distance', 'asc')
            ->limit($topK)
            ->with('category')
            ->get();

        return $products;
    }

    /**
     * Search with additional filters.
     *
     * @param  array<float>  $embedding
     * @return Collection<int, Product>
     */
    public function searchWithFilters(
        array $embedding,
        int $topK = 5,
        ?int $categoryId = null,
        ?string $brand = null,
        ?int $maxPrice = null,
        string $sortBy = 'relevance'
    ): Collection {
        $vectorString = '[' . implode(',', $embedding) . ']';

        $query = Product::select('products.*')
            ->selectRaw("(embedding <=> ?) AS distance", [$vectorString])
            ->whereNotNull('embedding');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($brand) {
            $query->where('brand', $brand);
        }

        if ($maxPrice) {
            $query->where('price', '<=', $maxPrice);
        }

        if ($sortBy === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sortBy === 'price_desc') {
            $query->orderBy('price', 'desc');
        }

        // Always fallback to distance to ensure deterministic behavior
        $query->orderBy('distance', 'asc');

        return $query->limit($topK)
            ->with('category')
            ->get();
    }
}
