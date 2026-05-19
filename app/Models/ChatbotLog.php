<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotLog extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'query',
        'top_k',
        'retrieved_products',
        'relevance_classifications',
        'noise_ratio',
        'response',
        'response_time_ms',
        'embedding_model',
        'chat_model',
    ];

    protected function casts(): array
    {
        return [
            'top_k' => 'integer',
            'retrieved_products' => 'array',
            'relevance_classifications' => 'array',
            'noise_ratio' => 'decimal:4',
            'response_time_ms' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
