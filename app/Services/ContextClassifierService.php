<?php

namespace App\Services;

class ContextClassifierService
{
    /**
     * Classify relevance of each retrieved product based on cosine distance.
     *
     * @param  array  $productsWithDistances  Collection of products with 'distance' attribute
     * @return array{classifications: array, noise_ratio: float}
     */
    public function classify(iterable $productsWithDistances, int $topK): array
    {
        $classifications = [];
        $totalRelevanceScore = 0.0;
        $count = 0;

        foreach ($productsWithDistances as $product) {
            $distance = $product->distance ?? 1.0;
            $count++;

            // Cosine distance for Gemini embedding usually ranges from 0 to 1.
            // Weighted relevance scoring:
            if ($distance <= 0.45) {
                $label = 'relevant';
                $relevanceScore = 1.0;
            } elseif ($distance <= 0.65) {
                $label = 'partially_relevant';
                $relevanceScore = 0.5;
            } else {
                $label = 'irrelevant';
                $relevanceScore = 0.0;
            }
            
            $totalRelevanceScore += $relevanceScore;

            $classifications[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'distance' => round($distance, 4),
                'relevance' => $label,
            ];
        }

        // Noise Ratio = 1.0 - (Average Relevance)
        $averageRelevance = $count > 0 ? $totalRelevanceScore / $count : 0;
        $noiseRatio = 1.0 - $averageRelevance;

        return [
            'classifications' => $classifications,
            'noise_ratio' => round($noiseRatio, 4),
        ];
    }
}
