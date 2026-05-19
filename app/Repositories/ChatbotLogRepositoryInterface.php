<?php

namespace App\Repositories;

interface ChatbotLogRepositoryInterface
{
    public function create(array $attributes): void;
}
