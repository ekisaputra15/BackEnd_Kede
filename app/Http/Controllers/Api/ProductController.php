<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use ApiResponse;

    /**
     * Get all products with filters and pagination
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Product::where('is_available', true);

            // Filter by category
            if ($request->has('category')) {
                $query->where('category_id', $request->category);
            }

            // Filter by price range
            if ($request->has('minPrice')) {
                $query->where('price', '>=', $request->minPrice);
            }
            if ($request->has('maxPrice')) {
                $query->where('price', '<=', $request->maxPrice);
            }

            // Search by name or description
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Sort
            $sort = $request->get('sort', 'newest');
            switch ($sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('review_count', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }

            // Pagination
            $limit = $request->get('limit', 10);
            $products = $query->paginate($limit);

            return $this->successResponse(
                $products->items(),
                'Products retrieved successfully',
                200,
                $this->paginationData($products)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve products: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get product detail
     */
    public function show($id): JsonResponse
    {
        try {
            $product = Product::with('category', 'reviews')
                ->findOrFail($id);

            return $this->successResponse($product, 'Product retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Product not found', [], 404);
        }
    }

    /**
     * Search products
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $keyword = $request->get('q', '');

            $products = Product::where('is_available', true)
                ->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                })
                ->paginate($request->get('limit', 10));

            return $this->successResponse(
                $products->items(),
                'Search results retrieved successfully',
                200,
                $this->paginationData($products)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Search failed: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get popular products
     */
    public function getPopular(): JsonResponse
    {
        try {
            $products = Product::where('is_available', true)
                ->orderBy('review_count', 'desc')
                ->limit(20)
                ->get();

            return $this->successResponse($products, 'Popular products retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve popular products: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get products with discount
     */
    public function getDeals(): JsonResponse
    {
        try {
            $products = Product::where('is_available', true)
                ->whereNotNull('discount_price')
                ->where('discount_price', '<', \DB::raw('price'))
                ->get();

            return $this->successResponse($products, 'Deal products retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve deal products: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request): JsonResponse
{
    try {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'unit' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'is_available' => 'boolean',
            'images' => 'nullable|array',
        ]);
        // Simpan path relatif saja (contoh: "products/filename.jpg")
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
        }
        $validated['images'] = $imagePaths;
        $product = Product::create($validated);
        return $this->successResponse($product, 'Product created successfully', 201);
    } catch (\Exception $e) {
        return $this->errorResponse('Failed to create product: ' . $e->getMessage(), [], 400);
    }
}
public function update(Request $request, $id): JsonResponse
{
    try {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'unit' => 'sometimes|string|max:50',
            'stock' => 'sometimes|integer|min:0',
            'is_available' => 'boolean',
            'images' => 'nullable|array',
        ]);
        if ($request->hasFile('images')) {
            // Hapus gambar lama dari storage jika ingin mengganti
            if ($product->images && is_array($product->images)) {
                foreach ($product->images as $oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $imagePaths = [];
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
            $validated['images'] = $imagePaths;
        }
        $product->update($validated);
        return $this->successResponse($product, 'Product updated successfully', 200);
    } catch (\Exception $e) {
        return $this->errorResponse('Failed to update product: ' . $e->getMessage(), [], 400);
    }
}
public function destroy($id): JsonResponse
{
    try {
        $product = Product::findOrFail($id);
        
        // Hapus file gambar dari storage sebelum hapus data di DB
        if ($product->images && is_array($product->images)) {
            foreach ($product->images as $path) {
                Storage::disk('public')->delete($path);
            }
        }
        
        $product->delete();
        return $this->successResponse(null, 'Product deleted successfully', 200);
    } catch (\Exception $e) {
        return $this->errorResponse('Failed to delete product: ' . $e->getMessage(), [], 400);
    }
}
}
