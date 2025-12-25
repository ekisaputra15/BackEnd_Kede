<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    use ApiResponse;

    /**
     * Get user's order history
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $query = Order::where('user_id', $user->id);

            // Filter by status
            if ($request->has('status')) {
                $query->where('order_status', $request->status);
            }

            // Filter by date range
            if ($request->has('startDate')) {
                $query->where('created_at', '>=', $request->startDate);
            }
            if ($request->has('endDate')) {
                $query->where('created_at', '<=', $request->endDate . ' 23:59:59');
            }

            $orders = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('limit', 10));

            return $this->successResponse(
                $orders->items(),
                'Orders retrieved successfully',
                200,
                $this->paginationData($orders)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve orders: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get order detail
     */
    public function show(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $order = Order::with('items.product', 'address')
                ->where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return $this->successResponse($order, 'Order retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Order not found', [], 404);
        }
    }

    /**
     * Create new order (checkout)
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'address_id' => 'required|uuid|exists:addresses,id',
            'payment_method' => 'required|string|in:COD,Bank Transfer,E-wallet',
            'delivery_fee' => 'sometimes|numeric|min:0',
            'discount' => 'sometimes|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();
            $cart = Cart::where('user_id', $user->id)->firstOrFail();

            if ($cart->items->isEmpty()) {
                return $this->errorResponse('Cart is empty', [], 400);
            }

            // Verify address belongs to user
            $address = $user->addresses()->findOrFail($request->address_id);

            $subtotal = $cart->total_amount;
            $deliveryFee = $request->get('delivery_fee', 0);
            $discount = $request->get('discount', 0);
            $totalAmount = $subtotal + $deliveryFee - $discount;

            // Create order using transaction
            $order = DB::transaction(function () use (
                $user,
                $cart,
                $address,
                $request,
                $subtotal,
                $deliveryFee,
                $discount,
                $totalAmount
            ) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                    'address_id' => $address->id,
                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'discount' => $discount,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'pending',
                    'order_status' => 'pending',
                ]);

                // Create order items from cart
                foreach ($cart->items as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'product_name' => $cartItem->product->name,
                        'quantity' => $cartItem->quantity,
                        'price' => $cartItem->price,
                        'subtotal' => $cartItem->subtotal,
                    ]);
                }

                // Clear cart
                CartItem::where('cart_id', $cart->id)->delete();
                $cart->total_amount = 0;
                $cart->save();

                return $order;
            });

            $order->load('items.product', 'address');

            return $this->successResponse($order, 'Order created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create order: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Cancel order
     */
    public function cancel(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $order = Order::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Only allow cancelling pending or processing orders
            if (!in_array($order->order_status, ['pending', 'processing'])) {
                return $this->errorResponse('Cannot cancel this order', [], 400);
            }

            $order->update(['order_status' => 'cancelled']);

            return $this->successResponse($order, 'Order cancelled successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to cancel order: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Track order status
     */
    public function track(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $order = Order::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return $this->successResponse([
                'order_number' => $order->order_number,
                'status' => $order->order_status,
                'payment_status' => $order->payment_status,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
                'address' => $order->address,
            ], 'Order tracking retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Order not found', [], 404);
        }
    }
}
