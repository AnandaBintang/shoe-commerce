<?php

namespace App\Repositories;

use App\Models\ChatbotLog;

class EloquentChatbotLogRepository implements ChatbotLogRepositoryInterface
{
    public function create(array $attributes): void
    {
        ChatbotLog::create($attributes);
    }
}
