<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    /**
     * Mark all of the user's notifications as read (called when the bell menu opens).
     */
    public function read(Request $request): Response
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->noContent();
    }

    /**
     * Remove one notification from the user's bell menu. Only the user's own notifications can be removed.
     */
    public function destroy(Request $request, string $id): Response
    {
        $request->user()->notifications()->whereKey($id)->delete();

        return response()->noContent();
    }
}
