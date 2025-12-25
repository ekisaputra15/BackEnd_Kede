<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class BannerController extends Controller
{
    use ApiResponse;

    /**
     * Get all active banners
     */
    public function index(): JsonResponse
    {
        try {
            $banners = Banner::where('is_active', true)
                ->orderBy('order', 'asc')
                ->get();

            return $this->successResponse($banners, 'Banners retrieved successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve banners: ' . $e->getMessage(), [], 500);
        }
    }
}
