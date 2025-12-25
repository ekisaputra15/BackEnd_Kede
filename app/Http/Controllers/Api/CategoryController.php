<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponse;

    /**
     * Get all categories
     */
    public function index(): JsonResponse
    {
        try {
            $categories = Category::where('is_active', true)
                ->get();

            return $this->successResponse($categories, 'Categories retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve categories: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get category by ID
     */
    public function show($id): JsonResponse
    {
        try {
            $category = Category::findOrFail($id);

            return $this->successResponse($category, 'Category retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Category not found', [], 404);
        }
    }

    /**
     * Get products by category
     */
    public function getProducts($id): JsonResponse
    {
        try {
            $category = Category::findOrFail($id);

            $products = $category->products()
                ->where('is_available', true)
                ->get();

            return $this->successResponse($products, 'Products retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Category not found', [], 404);
        }
    }
}
