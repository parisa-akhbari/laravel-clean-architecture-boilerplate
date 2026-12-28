<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Category\CategoriesListApiResource;
use App\Http\ApiRequests\Admin\Category\CategoryUpdateApiRequest;
use App\Services\CategoryService;
use Illuminate\Support\Facades\Storage;
use App\RestfulApi\ApiResponseBuilder;
use App\RestfulApi\Facades\ApiResponse;
use App\Responses\ApiResponseHandler;
use App\Http\Resources\Admin\Category\CategoryResource;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $service
    ) {}
	
    public function indexAdmin(Request $request)
    {
        $result = $this->service->paginate(
            $request->only(['search', 'is_active', 'parent_id', 'sortBy', 'sortOrder']),
            (int) $request->get('limit', 10)
        );

        return ApiResponseHandler::handle(
            result: $result, 
            successMessage: 'Categories retrieved successfully',
            resourceClass: CategoriesListApiResource::class
        );
    }

    public function index(Request $request)
    {
        $categories = $this->service->paginate(
            array_merge($request->all(), ['only_roots' => true]), 
            100 
        );

        return ApiResponseHandler::handle(
            result: $categories,
            successMessage: 'Categories retrieved successfully',
            resourceClass: CategoriesListApiResource::class
        );
    }

    public function update(CategoryUpdateApiRequest $request, Category $category)
    {
        $category = $this->service->update(
            $category,
            $request->validated(),
            $request->file('image')
        );

        return ApiResponseHandler::handle(
            result: $category,
            successMessage: 'category successfully updated.',
            resourceClass: CategoriesListApiResource::class 
        );
    }

}
