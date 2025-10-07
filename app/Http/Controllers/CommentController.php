<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Task;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Task $task) {
        // dd($request->all(), $task);
        $user = Auth::user();

        // ✅ Validate input
        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx'
        ]);

        // ✅ Handle file upload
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

        // ✅ Log in audit
        AuditLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'action' => $attachmentPath ? "Added comment with attachment" : "Added comment",
        ]);

        return back();
    }
}
