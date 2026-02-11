<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $items = UserNotification::where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        return response()->json([
            'items' => $items,
            'unread_count' => (int) $items->whereNull('read_at')->count(),
        ]);
    }

    public function markAllRead(Request $request)
    {
        $user = $request->user();
        UserNotification::where('user_id', $user->id)->whereNull('read_at')->update([
            'read_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function markRead(Request $request, UserNotification $notification)
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Không có quyền.'], 403);
        }

        $notification->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, UserNotification $notification)
    {
        if ($notification->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Không có quyền.'], 403);
        }

        $notification->delete();

        return response()->json(['success' => true]);
    }

    public function destroyAll(Request $request)
    {
        $user = $request->user();
        UserNotification::where('user_id', $user->id)->delete();

        return response()->json(['success' => true]);
    }
}
