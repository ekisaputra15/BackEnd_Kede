<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
{
    use ApiResponse;

    /**
     * Get all user addresses
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $addresses = Address::where('user_id', $user->id)->get();

            return $this->successResponse($addresses, 'Addresses retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve addresses: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get address by ID
     */
    public function show(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $address = Address::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return $this->successResponse($address, 'Address retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Address not found', [], 404);
        }
    }

    /**
     * Create new address
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'label' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'full_address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();

            // If setting as default, remove default from other addresses
            if ($request->boolean('is_default', false)) {
                Address::where('user_id', $user->id)
                    ->update(['is_default' => false]);
            }

            $address = Address::create([
                'user_id' => $user->id,
                'label' => $request->label,
                'recipient_name' => $request->recipient_name,
                'phone' => $request->phone,
                'full_address' => $request->full_address,
                'city' => $request->city,
                'province' => $request->province,
                'postal_code' => $request->postal_code,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_default' => $request->boolean('is_default', false),
            ]);

            return $this->successResponse($address, 'Address created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create address: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update address
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'label' => 'sometimes|string|max:255',
            'recipient_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'full_address' => 'sometimes|string',
            'city' => 'sometimes|string|max:100',
            'province' => 'sometimes|string|max:100',
            'postal_code' => 'sometimes|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_default' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation error', $validator->errors()->toArray(), 422);
        }

        try {
            $user = $request->user();
            $address = Address::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // If setting as default, remove default from other addresses
            if ($request->boolean('is_default', false) && !$address->is_default) {
                Address::where('user_id', $user->id)
                    ->update(['is_default' => false]);
            }

            $address->update($request->only([
                'label', 'recipient_name', 'phone', 'full_address',
                'city', 'province', 'postal_code', 'latitude', 'longitude', 'is_default'
            ]));

            return $this->successResponse($address, 'Address updated successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update address: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete address
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $address = Address::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $address->delete();

            return $this->successResponse([], 'Address deleted successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete address: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Set address as default
     */
    public function setDefault(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $address = Address::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Remove default from other addresses
            Address::where('user_id', $user->id)
                ->update(['is_default' => false]);

            // Set this address as default
            $address->update(['is_default' => true]);

            return $this->successResponse($address, 'Default address set successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to set default address: ' . $e->getMessage(), [], 500);
        }
    }
}
