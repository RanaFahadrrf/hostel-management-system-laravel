<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HostelOwnerNotificationController extends Controller
{
    public function index()
    {
        $user = Auth::guard('hostelowner')->user();

        return response()->json([
            'unread_count' => $user->unreadNotifications->count(),
            'notifications' => $user->notifications->take(10)->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'data' => $notification->data,
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at->diffForHumans(),
                ];
            })
        ]);
    }

    public function markAsRead()
    {
        $user = Auth::guard('hostelowner')->user();
        $user->unreadNotifications->markAsRead();

        return response()->json(['status' => 'success']);
    }
}
