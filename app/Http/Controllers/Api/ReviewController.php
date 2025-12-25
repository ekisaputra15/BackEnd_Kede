<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    use ApiResponse;

    /**
     * Get product reviews
     */
    public function getProductReviews($productId): JsonResponse
    {
        try {
            $reviews = Review::where('product_id', $productId)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return $this->successResponse(
                $reviews->items(),
                'Reviews retrieved successfully',
                200,
                $this->paginationData($reviews)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve reviews: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Create review for ordered product
     */
    public function store(Request $request, $orderId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|uuid|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();

            // Verify order belongs to user
            $order = $user->orders()->with('items')->findOrFail($orderId);

            // Verify product is in the order
            $orderItem = $order->items()->where('product_id', $request->product_id)->first();
            if (!$orderItem) {
                return $this->errorResponse('Product not found in this order', [], 400);
            }

            // Check if review already exists
            $existingReview = Review::where('product_id', $request->product_id)
                ->where('user_id', $user->id)
                ->where('order_id', $orderId)
                ->first();

            if ($existingReview) {
                return $this->errorResponse('You have already reviewed this product', [], 400);
            }

            $images = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('review-images', 'public');
                    $images[] = $path;
                }
            }

            $review = Review::create([
                'product_id' => $request->product_id,
                'user_id' => $user->id,
                'order_id' => $orderId,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'images' => !empty($images) ? $images : null,
            ]);

            // Update product rating
            $this->updateProductRating($request->product_id);

            return $this->successResponse($review, 'Review created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create review: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update review
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'sometimes|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();
            $review = Review::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $images = $review->images ?? [];

            if ($request->hasFile('images')) {
                // Delete old images
                foreach ($images as $image) {
                    if (Storage::exists($image)) {
                        Storage::delete($image);
                    }
                }

                $images = [];
                foreach ($request->file('images') as $image) {
                    $path = $image->store('review-images', 'public');
                    $images[] = $path;
                }
            }

            $review->update([
                'rating' => $request->get('rating', $review->rating),
                'comment' => $request->get('comment', $review->comment),
                'images' => !empty($images) ? $images : null,
            ]);

            // Update product rating
            $this->updateProductRating($review->product_id);

            return $this->successResponse($review, 'Review updated successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update review: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete review
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $review = Review::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $productId = $review->product_id;

            // Delete images
            if ($review->images) {
                foreach ($review->images as $image) {
                    if (Storage::exists($image)) {
                        Storage::delete($image);
                    }
                }
            }

            $review->delete();

            // Update product rating
            $this->updateProductRating($productId);

            return $this->successResponse([], 'Review deleted successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete review: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update product rating
     */
    private function updateProductRating($productId): void
    {
        $reviews = Review::where('product_id', $productId)->get();
        $count = $reviews->count();

        if ($count > 0) {
            $avgRating = $reviews->avg('rating');
            \App\Models\Product::where('id', $productId)
                ->update([
                    'rating' => round($avgRating, 2),
                    'review_count' => $count,
                ]);
        } else {
            \App\Models\Product::where('id', $productId)
                ->update([
                    'rating' => 0,
                    'review_count' => 0,
                ]);
        }
    }
}
