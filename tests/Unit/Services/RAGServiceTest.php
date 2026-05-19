<?php

use App\Models\Category;
use App\Models\Product;
use App\Repositories\CategoryRepositoryInterface;
use App\Repositories\ChatbotLogRepositoryInterface;
use App\Services\ContextClassifierService;
use App\Services\GeminiService;
use App\Services\GroqService;
use App\Services\RAGService;
use App\Services\VectorSearchService;
use Illuminate\Support\Collection;
use Mockery\MockInterface;
use Tests\TestCase;

uses(TestCase::class);

afterEach(function (): void {
    Mockery::close();
});

test('it queries products through mocked repositories without calling the database', function (): void {
    config([
        'gemini.system_prompt' => 'Use these products: {retrieved_products}',
        'gemini.chat_model' => 'gemini-test-model',
        'gemini.embedding_model' => 'embedding-test-model',
    ]);

    $userQuery = 'sepatu futsal nike dibawah 800 ribu';
    $standaloneQuery = 'sepatu futsal nike dibawah 800 ribu';
    $refinedQuery = 'sepatu nike';
    $embedding = [0.1, 0.2, 0.3];

    $category = (new Category)->forceFill([
        'id' => 10,
        'name' => 'Futsal',
        'slug' => 'futsal',
    ]);

    $product = (new Product)->forceFill([
        'id' => 25,
        'product_code' => 'SHOE-25',
        'name' => 'Nike Futsal Academy',
        'slug' => 'nike-futsal-academy',
        'category_id' => 10,
        'brand' => 'Nike',
        'price' => 750000,
        'image' => 'nike-futsal.webp',
        'description' => 'Sepatu futsal ringan untuk lapangan indoor.',
    ]);
    $product->distance = 0.1234;
    $product->setRelation('category', $category);

    $products = new Collection([$product]);

    $geminiService = Mockery::mock(GeminiService::class, function (MockInterface $mock) use (
        $userQuery,
        $standaloneQuery,
        $refinedQuery,
        $embedding
    ): void {
        $mock->shouldReceive('generateStandaloneQuery')
            ->once()
            ->with($userQuery, [])
            ->andReturn($standaloneQuery);

        $mock->shouldReceive('extractConstraints')
            ->once()
            ->with($standaloneQuery)
            ->andReturn([
                'brand' => 'Nike',
                'max_price' => 800000,
                'category_slug' => 'futsal',
                'sort_by' => 'price_asc',
                'refined_query' => $refinedQuery,
            ]);

        $mock->shouldReceive('generateEmbedding')
            ->once()
            ->with($refinedQuery)
            ->andReturn($embedding);

        $mock->shouldReceive('chatCompletion')
            ->once()
            ->with(
                Mockery::on(fn (string $prompt): bool => str_contains($prompt, 'Nike Futsal Academy')),
                $userQuery,
                []
            )
            ->andReturn('Rekomendasi terbaik adalah Nike Futsal Academy.');
    });

    $groqService = Mockery::mock(GroqService::class);
    $groqService->shouldNotReceive('generateStandaloneQuery');
    $groqService->shouldNotReceive('extractConstraints');
    $groqService->shouldNotReceive('chatCompletion');

    $vectorSearchService = Mockery::mock(VectorSearchService::class, function (MockInterface $mock) use ($embedding, $products): void {
        $mock->shouldReceive('searchWithFilters')
            ->once()
            ->with($embedding, 5, 10, 'Nike', 800000, 'price_asc')
            ->andReturn($products);
    });

    $classifierService = Mockery::mock(ContextClassifierService::class, function (MockInterface $mock) use ($products): void {
        $mock->shouldReceive('classify')
            ->once()
            ->with($products, 5)
            ->andReturn([
                'classifications' => [
                    [
                        'product_id' => 25,
                        'product_name' => 'Nike Futsal Academy',
                        'distance' => 0.1234,
                        'relevance' => 'relevant',
                    ],
                ],
                'noise_ratio' => 0.0,
            ]);
    });

    $categoryRepository = Mockery::mock(CategoryRepositoryInterface::class, function (MockInterface $mock): void {
        $mock->shouldReceive('findIdBySlug')
            ->once()
            ->with('futsal')
            ->andReturn(10);
    });

    $chatbotLogRepository = Mockery::mock(ChatbotLogRepositoryInterface::class, function (MockInterface $mock): void {
        $mock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(fn (array $attributes): bool => $attributes['query'] === 'sepatu futsal nike dibawah 800 ribu'
                && $attributes['top_k'] === 5
                && $attributes['retrieved_products'] === [
                    [
                        'id' => 25,
                        'name' => 'Nike Futsal Academy',
                        'distance' => 0.1234,
                    ],
                ]
                && $attributes['relevance_classifications'][0]['relevance'] === 'relevant'
                && $attributes['noise_ratio'] === 0.0
                && $attributes['response'] === 'Rekomendasi terbaik adalah Nike Futsal Academy.'
                && $attributes['embedding_model'] === 'embedding-test-model'
                && $attributes['chat_model'] === 'gemini-test-model'));
    });

    $service = new RAGService(
        $geminiService,
        $groqService,
        $vectorSearchService,
        $classifierService,
        $categoryRepository,
        $chatbotLogRepository,
    );

    $result = $service->query($userQuery);

    expect($result['response'])->toBe('Rekomendasi terbaik adalah Nike Futsal Academy.')
        ->and($result['products'])->toHaveCount(1)
        ->and($result['products'][0])->toMatchArray([
            'id' => 25,
            'name' => 'Nike Futsal Academy',
            'slug' => 'nike-futsal-academy',
            'brand' => 'Nike',
            'price' => 750000,
            'formatted_price' => 'Rp 750.000',
            'image' => 'nike-futsal.webp',
            'category' => 'Futsal',
            'distance' => 0.1234,
        ])
        ->and($result['classifications'])->toBe([
            [
                'product_id' => 25,
                'product_name' => 'Nike Futsal Academy',
                'distance' => 0.1234,
                'relevance' => 'relevant',
            ],
        ])
        ->and($result['noise_ratio'])->toBe(0.0);
});
