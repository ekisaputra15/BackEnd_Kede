<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use ApiResponse;

    /**
     * Process payment
     */
    public function process(Request $request): JsonResponse
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'order_id' => 'required|uuid|exists:orders,id',
            'payment_method' => 'required|string|in:COD,Bank Transfer,E-wallet',
            'payment_gateway_response' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();
            $order = $user->orders()->findOrFail($request->order_id);

            // For COD, payment is handled after delivery
            if ($request->payment_method === 'COD') {
                $order->update([
                    'payment_status' => 'pending',
                    'order_status' => 'processing',
                ]);

                return $this->successResponse([
                    'order' => $order,
                    'payment_status' => 'pending',
                    'message' => 'Order created. Payment will be collected on delivery.',
                ], 'Payment processed successfully', 200);
            }

            // For other payment methods, process with gateway
            // This is a placeholder - integrate with actual payment gateway

            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'processing',
            ]);

            return $this->successResponse([
                'order' => $order,
                'payment_status' => 'paid',
            ], 'Payment processed successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Payment processing failed: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Check payment status
     */
    public function checkStatus($paymentId): JsonResponse
    {
        try {
            // Placeholder for checking payment status from gateway
            return $this->successResponse([
                'payment_id' => $paymentId,
                'status' => 'completed',
            ], 'Payment status retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to check payment status: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Payment gateway webhook
     */
    public function webhook(Request $request): JsonResponse
    {
        try {
            // Process webhook from payment gateway
            // Update order payment status based on gateway response

            return $this->successResponse([], 'Webhook processed successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Webhook processing failed: ' . $e->getMessage(), [], 500);
        }
    }
}
