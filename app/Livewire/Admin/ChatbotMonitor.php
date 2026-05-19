<?php

namespace App\Livewire\Admin;

use App\Models\ChatbotLog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ChatbotMonitor extends Component
{
    use WithPagination;

    public ?int $topKFilter = null;

    public function render()
    {
        $logs = ChatbotLog::with('user')
            ->when($this->topKFilter, fn ($q) => $q->where('top_k', $this->topKFilter))
            ->latest()
            ->paginate(20);

        $avgResponseTime = ChatbotLog::avg('response_time_ms');
        $avgNoiseRatio = ChatbotLog::avg('noise_ratio');
        $totalQueries = ChatbotLog::count();

        return view('livewire.admin.chatbot-monitor', [
            'logs' => $logs,
            'avgResponseTime' => $avgResponseTime,
            'avgNoiseRatio' => $avgNoiseRatio,
            'totalQueries' => $totalQueries,
        ])->title('Monitor Chatbot');
    }
}
