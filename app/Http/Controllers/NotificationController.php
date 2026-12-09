<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Request $request, string $notificationId)
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($notificationId);

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;
        if (is_string($url) && str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return redirect($url);
        }

        return back();
    }
}
