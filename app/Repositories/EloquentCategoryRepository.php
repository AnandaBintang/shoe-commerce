<?php

namespace App\Repositories;

use App\Models\Category;

class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    public function findIdBySlug(string $slug): ?int
    {
        return Category::where('slug', $slug)->value('id');
    }
}
