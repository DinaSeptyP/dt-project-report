<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectNotification;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $project->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        // Buat notif ke owner project
        if ($project->created_by !== auth()->id()) {
            $project->notifications()->create([
                'user_id' => $project->created_by,
                'is_read' => false,
            ]);
        }

        // **Redirect ke show page** (PRG)
        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Comment added.');
    }

    public function markAsRead($id)
    {
        $comment = \App\Models\ProjectComment::findOrFail($id);

        // hanya boleh di-mark as read oleh user lain (bukan yang nulis)
        if ($comment->user_id !== auth()->id()) {
            $comment->is_read = true;
            $comment->save();
        }

        return redirect()->back();
    }


    public function fetch(Project $project)
    {
        $comments = $project->comments()->with('user')->orderBy('created_at', 'asc')->get()->map(function ($c) {
            return [
                'id' => $c->id,
                'user_id' => $c->user_id,
                'user_name' => $c->user->name,
                'comment' => $c->comment,
                'is_read' => $c->is_read,
                'created_at' => $c->created_at->diffForHumans(),
            ];
        });

        return response()->json([
            'comments' => $comments
        ]);
    }

    public function markAllRead(Project $project)
    {
        $project->comments()
            ->where('user_id', '!=', auth()->id())
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
