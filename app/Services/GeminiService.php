<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $baseUrl;
    private string $embeddingModel;
    private string $chatModel;
    private int $embeddingDimensions;
    private float $temperature;

    public function __construct()
    {
        $this->apiKey = config('gemini.api_key');
        $this->baseUrl = config('gemini.base_url');
        $this->embeddingModel = config('gemini.embedding_model');
        $this->chatModel = config('gemini.chat_model');
        $this->embeddingDimensions = config('gemini.embedding_dimensions');
        $this->temperature = config('gemini.temperature');
    }

    /**
     * Generate embedding vector for given text.
     *
     * @return array<float>
     */
    public function generateEmbedding(string $text): array
    {
        $url = "{$this->baseUrl}/models/{$this->embeddingModel}:embedContent?key={$this->apiKey}";

        $payload = [
            'model' => "models/{$this->embeddingModel}",
            'content' => [
                'parts' => [
                    ['text' => $text],
                ],
            ],
            'outputDimensionality' => $this->embeddingDimensions,
        ];

        $response = Http::timeout(30)
            ->retry(3, 1000)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error('Gemini embedding API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Gagal membuat embedding: ' . $response->body());
        }

        $data = $response->json();

        return $data['embedding']['values'] ?? [];
    }

    /**
     * Generate chat completion response.
     */
    public function chatCompletion(string $systemPrompt, string $userMessage, array $chatHistory = []): string
    {
        $url = "{$this->baseUrl}/models/{$this->chatModel}:generateContent?key={$this->apiKey}";

        // Build contents array with chat history
        $contents = [];

        foreach ($chatHistory as $msg) {
            $contents[] = [
                'role' => $msg['role'],
                'parts' => [['text' => $msg['text']]],
            ];
        }

        // Add current user message
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => $this->temperature,
                'maxOutputTokens' => 2048,
            ],
        ];

        $response = Http::timeout(60)
            ->retry(3, 2000)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error('Gemini chat API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Gagal mendapatkan respons AI: ' . $response->body());
        }

        $data = $response->json();

        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            Log::warning('Gemini chat response missing expected text', ['response' => $data]);
            return 'Maaf, saya tidak bisa memberikan jawaban saat ini. (Error: Format respons AI tidak valid atau diblokir)';
        }

        return $data['candidates'][0]['content']['parts'][0]['text'];
    }

    /**
     * Rewrite user query to be a standalone query based on conversation history.
     */
    public function generateStandaloneQuery(string $userQuery, array $chatHistory): string
    {
        if (empty($chatHistory)) {
            return $userQuery;
        }

        $url = "{$this->baseUrl}/models/{$this->chatModel}:generateContent?key={$this->apiKey}";

        $systemPrompt = "Given the following conversation history and a follow-up user query, rephrase the follow-up query to be a standalone search query that contains all necessary context from the history. If the follow-up query is already standalone, just return it. Do not answer the query, only rewrite it.";

        $historyText = "";
        foreach ($chatHistory as $msg) {
            $role = $msg['role'] === 'user' ? 'User' : 'Assistant';
            $historyText .= "{$role}: {$msg['text']}\n";
        }

        $prompt = "Conversation History:\n{$historyText}\nFollow-up query: {$userQuery}\nStandalone query:";

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.1,
            ],
        ];

        $response = Http::timeout(20)->retry(2, 1000)->post($url, $payload);

        if ($response->failed()) {
            return $userQuery;
        }

        $data = $response->json();
        return $data['candidates'][0]['content']['parts'][0]['text'] ?? $userQuery;
    }

    /**
     * Extract intent and SQL constraints from user query using LLM.
     *
     * @return array{brand?: string|null, max_price?: int|null, category_slug?: string|null, refined_query?: string}
     */
    public function extractConstraints(string $userQuery): array
    {
        $url = "{$this->baseUrl}/models/{$this->chatModel}:generateContent?key={$this->apiKey}";

        $systemPrompt = "You are an AI assistant that extracts search filters from user queries for a shoe e-commerce store.
Return ONLY a valid JSON object without any markdown formatting.
Extract the following keys if present in the user's query:
- 'brand' (string: e.g., 'Nike', 'Adidas', 'Puma', or null if not specified)
- 'max_price' (integer: maximum price budget in IDR, e.g., if user says 'dibawah 800 ribu', return 800000. null if not specified)
- 'category_slug' (string: match to one of 'running', 'casual', 'futsal', 'hiking', 'training', 'sandal'. null if not specified)
- 'sort_by' (string: match to one of 'price_asc' (cheapest), 'price_desc' (most expensive), 'relevance'. Default to 'relevance' if not specified)
- 'refined_query' (string: the core semantic meaning of the search WITHOUT the explicit price or category constraints, for semantic search)

Example Query: 'Aku pengen cari sepatu futsal termurah dibawah 800'
Returns: {\"brand\": null, \"max_price\": 800000, \"category_slug\": \"futsal\", \"sort_by\": \"price_asc\", \"refined_query\": \"sepatu\"}";

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $userQuery]],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.1,
                'responseMimeType' => 'application/json',
            ],
        ];

        $response = Http::timeout(30)->retry(2, 1000)->post($url, $payload);

        if ($response->failed()) {
            Log::warning('Gemini constraint extraction failed', ['body' => $response->body()]);
            return ['refined_query' => $userQuery];
        }

        $text = $response->json('candidates.0.content.parts.0.text') ?? '{}';
        
        return json_decode($text, true) ?? ['refined_query' => $userQuery];
    }
}
