<?php

namespace App\Livewire\Store;

use App\Services\RAGService;
use Livewire\Attributes\On;
use Livewire\Component;

class Chatbot extends Component
{
    public bool $isOpen = false;
    public string $message = '';
    public array $messages = [];
    public int $topK = 5;
    public bool $isTyping = false;

    public function mount()
    {
        $this->messages = session()->get('chatbot_messages', []);
        $this->isOpen = session()->get('chatbot_is_open', false);
    }

    public function toggle(): void
    {
        $this->isOpen = ! $this->isOpen;
        session()->put('chatbot_is_open', $this->isOpen);
    }

    public function sendMessage(): void
    {
        if (empty(trim($this->message))) {
            return;
        }

        $userMessage = trim($this->message);
        $this->message = '';

        $this->isTyping = true;

        // Add user message to UI immediately
        $this->messages[] = [
            'role' => 'user',
            'text' => $userMessage,
            'products' => [],
        ];
        
        session()->put('chatbot_messages', $this->messages);

        // Defer the AI generation to another request so the UI updates with the user's message first
        $this->dispatch('start-generation', query: $userMessage);
    }

    #[On('start-generation')]
    public function generateResponse(string $query): void
    {
        try {
            // Get chat history excluding the last message (which is the current query)
            $history = array_slice($this->messages, 0, -1);

            $ragService = app(RAGService::class);
            $result = $ragService->query(
                userQuery: $query,
                topK: $this->topK,
                userId: auth()->id(),
                sessionId: session()->getId(),
                chatHistory: $history
            );

            $this->messages[] = [
                'role' => 'assistant',
                'text' => $result['response'],
                'products' => $result['products'],
                'noise_ratio' => $result['noise_ratio'],
                'response_time_ms' => $result['response_time_ms'],
            ];
            
            // Clean array structure to prevent Livewire Synth hydration issues with deeply nested objects
            $this->messages = json_decode(json_encode($this->messages), true);
        } catch (\Throwable $e) {
            $this->messages[] = [
                'role' => 'assistant',
                'text' => 'Maaf, terjadi kesalahan. Silakan coba lagi. (' . $e->getMessage() . ')',
                'products' => [],
            ];
        }
        
        $this->isTyping = false;
        session()->put('chatbot_messages', $this->messages);
        
        $this->dispatch('scroll-bottom');
    }

    public function clearChat(): void
    {
        $this->messages = [];
        $this->isTyping = false;
        session()->forget('chatbot_messages');
    }

    public function render()
    {
        return view('livewire.store.chatbot');
    }
}
