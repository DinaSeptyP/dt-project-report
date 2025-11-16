<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function fetch()
    {
        $user = Auth::user();

        $notifications = $user->notifications()->latest()->get()->map(function ($notif) {
            return [
                'id' => $notif->id,
                'project_id' => $notif->project_id,
                'project_name' => $notif->project->name ?? 'Project deleted',
                'comment' => $notif->comment ?? '',
                'is_read' => $notif->is_read,
                'time' => $notif->created_at->diffForHumans(),
            ];
        });

        $unread = $notifications->where('is_read', false)->count();

        return response()->json([
            'notifications' => $notifications,
            'unread' => $unread,
        ]);
    }

    public function markAsRead($id)
    {
        $notif = Auth::user()->notifications()->findOrFail($id);
        $notif->is_read = true;
        $notif->save();

        return response()->json(['success' => true]);
    }
}
