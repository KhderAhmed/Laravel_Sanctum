<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Notifications', 'Database notifications, also pushed in real time through Reverb.')]
class NotificationController extends Controller
{
    /** GET /notifications */
    #[Endpoint('List notifications', 'Paginated, with unread_count at the top level.')]
    public function index(Request $request): AnonymousResourceCollection
    {
        return NotificationResource::collection($request->user()->notifications()->paginate(15))
            ->additional(['unread_count' => $request->user()->unreadNotifications()->count()]);
    }

    /** POST /notifications/{id}/read */
    #[Endpoint('Mark a notification as read', 'Only your own notifications.')]
    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $request->user()->notifications()->where('id', $id)->firstOrFail()->markAsRead();

        return response()->json(['message' => 'Notification marked as read.']);
    }

    /** POST /notifications/read-all */
    #[Endpoint('Mark all notifications as read', 'Marks every unread notification of the user.')]
    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['message' => 'All notifications marked as read.']);
    }
}
