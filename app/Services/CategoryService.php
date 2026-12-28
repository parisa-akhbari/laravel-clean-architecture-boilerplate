<?php

namespace App\Services;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Base\ServiceWrapper;
use App\Base\ServiceResult;
use App\Models\Category;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $repository,
        protected ServiceWrapper $wrapper
    ) {}

    /**
     * Example of a simple read operation.
     */
    public function paginate(array $filters, int $limit = 15): ServiceResult
    {
        return $this->wrapper(function () use ($filters, $limit) {
            return $this->repository->paginate($filters, $limit);
        });
    }

    /**
     * Example of a simple update operation.
     */
    public function update(Category $category, array $data): ServiceResult
    {
        return $this->wrapper(function () use ($category, $data) {
            return $this->repository->update($category, $data);
        });
    }

    // Other complex business logic methods are implemented in the core system.
}
