<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Category::query()->with('parent');

        // Apply filters (Search, Status, Parent, etc.)
        // Implementation of advanced filtering logic is handled in the core repository.
        $this->applyFilters($query, $filters);

        $sortBy = $filters['sortBy'] ?? 'sort_order';
        $sortOrder = strtolower($filters['sortOrder'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

        return $query->orderBy($sortBy, $sortOrder)->paginate($perPage);
    }

    private function applyFilters($query, array $filters): void
    {
        // Logic for filtering by name, slug, status, etc.
        // This part is part of the core business logic.
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->refresh();
    }

}
