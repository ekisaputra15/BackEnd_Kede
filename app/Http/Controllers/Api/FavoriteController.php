<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{
    use ApiResponse;

    /**
     * Get user's favorite products
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $favorites = Favorite::where('user_id', $user->id)
                ->with('product')
                ->paginate($request->get('limit', 10));

            return $this->successResponse(
                $favorites->items(),
                'Favorites retrieved successfully',
                200,
                $this->paginationData($favorites)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve favorites: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Add product to favorites
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|uuid|exists:products,id',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();

            // Check if already favorited
            $existing = Favorite::where('user_id', $user->id)
                ->where('product_id', $request->product_id)
                ->first();

            if ($existing) {
                return $this->errorResponse('Product already in favorites', [], 400);
            }

            $favorite = Favorite::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
            ]);

            return $this->successResponse($favorite, 'Product added to favorites successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to add favorite: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Remove product from favorites
     */
    public function destroy(Request $request, $productId): JsonResponse
    {
        try {
            $user = $request->user();
            $favorite = Favorite::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->firstOrFail();

            $favorite->delete();

            return $this->successResponse([], 'Product removed from favorites successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to remove favorite: ' . $e->getMessage(), [], 500);
        }
    }
}
