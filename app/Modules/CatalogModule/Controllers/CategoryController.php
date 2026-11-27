<?php

namespace Modules\CatalogModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\CatalogModule\Models\Category;
use Modules\CatalogModule\Requests\StoreCategoryRequest;
use Modules\CatalogModule\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Category::query()->where('is_active', true)->withCount('products')->orderBy('name')->get()
        );
    }

    public function show(Category $category): JsonResponse
    {
        abort_unless($category->is_active, 404);

        return response()->json($category->load('products'));
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());

        return response()->json($category, 201);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());

        return response()->json($category->fresh());
    }

    public function destroy(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json(status: 204);
    }
}
