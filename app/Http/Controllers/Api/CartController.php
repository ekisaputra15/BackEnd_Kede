<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    use ApiResponse;

    /**
     * Get user's cart
     */
    public function getCart(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
            
            $cart->load('items.product');

            return $this->successResponse($cart, 'Cart retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve cart: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Add item to cart
     */
    public function addItem(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|uuid|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();
            $product = Product::findOrFail($request->product_id);

            // Check stock
            if ($product->stock < $request->quantity) {
                return $this->errorResponse('Insufficient stock', [], 400);
            }

            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            // Check if item already in cart
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $request->product_id)
                ->first();

            if ($existingItem) {
                $existingItem->quantity += $request->quantity;
                $existingItem->subtotal = $existingItem->quantity * $existingItem->price;
                $existingItem->save();
                $item = $existingItem;
            } else {
                $item = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                    'price' => $product->discount_price ?? $product->price,
                    'subtotal' => $request->quantity * ($product->discount_price ?? $product->price),
                ]);
            }

            // Update cart total
            $this->updateCartTotal($cart);

            return $this->successResponse($item, 'Item added to cart successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to add item to cart: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update cart item quantity
     */
    public function updateItem(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();
            $item = CartItem::with('cart')
                ->where('id', $id)
                ->whereHas('cart', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->firstOrFail();

            $product = $item->product;

            // Check stock
            if ($product->stock < $request->quantity) {
                return $this->errorResponse('Insufficient stock', [], 400);
            }

            $item->quantity = $request->quantity;
            $item->subtotal = $request->quantity * $item->price;
            $item->save();

            // Update cart total
            $this->updateCartTotal($item->cart);

            return $this->successResponse($item, 'Cart item updated successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update cart item: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Remove item from cart
     */
    public function removeItem(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $item = CartItem::with('cart')
                ->where('id', $id)
                ->whereHas('cart', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->firstOrFail();

            $cart = $item->cart;
            $item->delete();

            // Update cart total
            $this->updateCartTotal($cart);

            return $this->successResponse([], 'Item removed from cart successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to remove item from cart: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Clear cart
     */
    public function clearCart(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $cart = Cart::where('user_id', $user->id)->firstOrFail();

            CartItem::where('cart_id', $cart->id)->delete();
            $cart->total_amount = 0;
            $cart->save();

            return $this->successResponse([], 'Cart cleared successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to clear cart: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update cart total amount
     */
    private function updateCartTotal(Cart $cart): void
    {
        $total = CartItem::where('cart_id', $cart->id)->sum('subtotal');
        $cart->update(['total_amount' => $total]);
    }
}
