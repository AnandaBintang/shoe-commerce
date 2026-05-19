<?php

namespace App\Livewire\Admin;

use App\Services\RAGService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ExperimentDashboard extends Component
{
    public string $testQuery = '';
    public array $results = [];
    public bool $isRunning = false;

    public function runExperiment(): void
    {
        if (empty(trim($this->testQuery))) {
            return;
        }

        $this->isRunning = true;
        $this->results = [];

        $ragService = app(RAGService::class);
        $kValues = [1, 3, 5, 10];

        foreach ($kValues as $k) {
            try {
                $result = $ragService->query(
                    userQuery: trim($this->testQuery),
                    topK: $k,
                    userId: auth()->id(),
                    sessionId: 'experiment-' . session()->getId(),
                );

                $this->results[] = [
                    'k' => $k,
                    'response' => $result['response'],
                    'products' => $result['products'],
                    'classifications' => $result['classifications'],
                    'noise_ratio' => $result['noise_ratio'],
                    'response_time_ms' => $result['response_time_ms'],
                ];
            } catch (\Throwable $e) {
                $this->results[] = [
                    'k' => $k,
                    'response' => 'Error: ' . $e->getMessage(),
                    'products' => [],
                    'classifications' => [],
                    'noise_ratio' => 0,
                    'response_time_ms' => 0,
                ];
            }
        }

        $this->isRunning = false;
    }

    public function render()
    {
        return view('livewire.admin.experiment-dashboard')->title('Eksperimen RAG');
    }
}
