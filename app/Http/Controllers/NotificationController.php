<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Clear all notifications for the authenticated user.
     * By default, marks all unread as read (so the notification badge & list clear).
     * If action=delete or delete parameter is present, removes them.
     */
    public function clearAll(Request $request)
    {
        $userId = Auth::id();
        if ($userId) {
            if ($request->input('action') === 'delete' || $request->has('delete')) {
                DB::table('notifications')
                    ->where('notifiable_type', 'App\Models\User')
                    ->where('notifiable_id', $userId)
                    ->delete();
            } else {
                DB::table('notifications')
                    ->where('notifiable_type', 'App\Models\User')
                    ->where('notifiable_id', $userId)
                    ->whereNull('read_at')
                    ->update([
                        'read_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'All notifications cleared successfully.'
            ]);
        }

        return back()->with('success', 'All notifications cleared successfully.');
    }

    /**
     * Clear / dismiss an individual notification.
     */
    public function clearSingle(Request $request, $id)
    {
        $userId = Auth::id();
        if ($userId) {
            if ($request->input('action') === 'delete' || $request->has('delete')) {
                DB::table('notifications')
                    ->where('notifiable_type', 'App\Models\User')
                    ->where('notifiable_id', $userId)
                    ->where('id', $id)
                    ->delete();
            } else {
                DB::table('notifications')
                    ->where('notifiable_type', 'App\Models\User')
                    ->where('notifiable_id', $userId)
                    ->where('id', $id)
                    ->update([
                        'read_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification cleared.'
            ]);
        }

        return back()->with('success', 'Notification cleared.');
    }
}
