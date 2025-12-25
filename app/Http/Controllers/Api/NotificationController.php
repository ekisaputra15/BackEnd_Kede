<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponse;

    /**
     * Get user notifications
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $notifications = Notification::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate($request->get('limit', 10));

            return $this->successResponse(
                $notifications->items(),
                'Notifications retrieved successfully',
                200,
                $this->paginationData($notifications)
            );
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve notifications: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $notification = Notification::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $notification->update(['is_read' => true]);

            return $this->successResponse($notification, 'Notification marked as read', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to mark notification as read: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            return $this->successResponse([], 'All notifications marked as read', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to mark notifications as read: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete notification
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $user = $request->user();
            $notification = Notification::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $notification->delete();

            return $this->successResponse([], 'Notification deleted successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete notification: ' . $e->getMessage(), [], 500);
        }
    }
}
