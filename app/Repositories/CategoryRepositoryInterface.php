<?php

namespace App\Repositories;

interface CategoryRepositoryInterface
{
    public function findIdBySlug(string $slug): ?int;
}
