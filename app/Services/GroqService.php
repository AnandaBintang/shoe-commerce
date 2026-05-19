<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
        $this->model = config('services.groq.model', 'llama-3.1-8b-instant');
    }

    /**
     * Generate chat completion response using Groq.
     */
    public function chatCompletion(string $systemPrompt, string $userMessage, array $chatHistory = []): string
    {
        $url = 'https://api.groq.com/openai/v1/chat/completions';

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($chatHistory as $msg) {
            $messages[] = [
                // Groq uses 'assistant' not 'model'
                'role' => $msg['role'] === 'model' || $msg['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $msg['text'],
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => config('gemini.temperature'),
            'max_tokens' => 2048,
        ];

        $response = Http::withToken($this->apiKey)
            ->timeout(60)
            ->retry(3, 1000)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error('Groq chat API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Gagal mendapatkan respons dari Groq: ' . $response->body());
        }

        $data = $response->json();

        return $data['choices'][0]['message']['content'] ?? 'Maaf, saya tidak bisa memberikan jawaban saat ini.';
    }

    /**
     * Rewrite user query to be a standalone query based on conversation history using Groq.
     */
    public function generateStandaloneQuery(string $userQuery, array $chatHistory): string
    {
        if (empty($chatHistory)) {
            return $userQuery;
        }

        $url = 'https://api.groq.com/openai/v1/chat/completions';

        $systemPrompt = "Given the following conversation history and a follow-up user query, rephrase the follow-up query to be a standalone search query that contains all necessary context from the history. If the follow-up query is already standalone, just return it. Do not answer the query, only rewrite it.";

        $historyText = "";
        foreach ($chatHistory as $msg) {
            $role = $msg['role'] === 'user' ? 'User' : 'Assistant';
            $historyText .= "{$role}: {$msg['text']}\n";
        }

        $prompt = "Conversation History:\n{$historyText}\nFollow-up query: {$userQuery}\nStandalone query:";

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $prompt],
        ];

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.1,
        ];

        $response = Http::withToken($this->apiKey)
            ->timeout(20)
            ->retry(2, 1000)
            ->post($url, $payload);

        if ($response->failed()) {
            return $userQuery;
        }

        $data = $response->json();
        return $data['choices'][0]['message']['content'] ?? $userQuery;
    }

    /**
     * Extract intent and SQL constraints from user query using Groq.
     *
     * @return array{brand?: string|null, max_price?: int|null, category_slug?: string|null, refined_query?: string}
     */
    public function extractConstraints(string $userQuery): array
    {
        $url = 'https://api.groq.com/openai/v1/chat/completions';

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

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userQuery],
        ];

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.1,
            'response_format' => ['type' => 'json_object'],
        ];

        $response = Http::withToken($this->apiKey)
            ->timeout(30)
            ->retry(2, 1000)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::warning('Groq constraint extraction failed', ['body' => $response->body()]);
            throw new \RuntimeException('Groq constraint extraction failed: ' . $response->body());
        }

        $text = $response->json('choices.0.message.content') ?? '{}';
        
        return json_decode($text, true) ?? ['refined_query' => $userQuery];
    }
}
