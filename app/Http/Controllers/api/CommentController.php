<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Task;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $user = Auth::user();

        // ✅ Validate
        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx'
        ]);

        // ✅ Handle file upload if present
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('comments', 'public');
        }

        // ✅ Create comment
        $comment = Comment::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'content' => $validated['content'],
            'attachment' => $attachmentPath,
        ]);

        // ✅ Log in audit table
        AuditLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'action' => $attachmentPath
                ? "Added comment with attachment"
                : "Added comment",
        ]);

        // ✅ Return response
        return response()->json([
            'message' => 'Comment added successfully.',
            'data' => [
                'id' => $comment->id,
                'task_id' => $comment->task_id,
                'user_id' => $comment->user_id,
                'content' => $comment->content,
                'attachment_url' => $attachmentPath ? asset('storage/' . $attachmentPath) : null,
                'created_at' => $comment->created_at,
            ]
        ], 201);
    }
}
