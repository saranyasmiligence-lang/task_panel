<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // public function __construct()
    // {
    //     // Protect all routes with JWT
    //     $this->middleware('auth:api');
    // }

    // List tasks
    public function index()
    {
        $user = Auth::guard('api')->user();

        if ($user->role == 'admin') {
            $tasks = Task::with('requester','contributor','creator')->latest()->get();
        } elseif ($user->role == 'requester') {
            $tasks = Task::with('requester','contributor','creator')->where(function($q) use ($user) {
                    $q->where('requester_id', $user->id)
                    ->orWhere('created_by', $user->id);
                })->get();
        } else {
            $tasks = Task::with('requester','contributor','creator')->where(function($q) use ($user) {
                    $q->where('contributor_id', $user->id)
                    ->orWhere('created_by', $user->id);
                })->get();
        }

        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    // Show single task with comments and audit logs
    public function show(Task $task)
    {
        $task->load('comments.user', 'audits.user');

        return response()->json([
            'success' => true,
            'data' => $task
        ]);
    }

    // Create a new task
    public function store(Request $request)
    {
        $user = Auth::guard('api')->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|nullable|string',
            'requester_id' => $user->role === 'admin' ? 'required|exists:users,id' : 'nullable',
            'contributor_id' => $user->role === 'admin' ? 'required|exists:users,id' : 'nullable',
        ]);
        // dd($request->all());

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => $user->id,
            'requester_id' => $user->role == 'admin' ? intval($request->requester_id) : Auth::id(),
            'contributor_id' => $user->role == 'admin' ? intval($request->contributor_id) : Auth::id(),
            'status' => 'OPEN'
        ]);

        AuditLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'action' => "Task created"
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    // Update task status
    public function updateStatus(Request $request, Task $task)
    {
        // dd($request->all(), $task);
        $user = Auth::guard('api')->user();

        $request->validate([
            'status' => 'required|in:OPEN,IN_PROGRESS,COMPLETED,VERIFIED,CANCELLED'
        ]);

        $oldStatus = $task->status;
        $task->update(['status' => $request->status]);

        AuditLog::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'action' => "Status changed from $oldStatus to {$request->status}"
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $task
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $user = Auth::guard('api')->user();

        // Authorization check
        if ($user->role !== 'admin' && $task->requester_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this task.'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status' => 'sometimes|in:OPEN,IN_PROGRESS,COMPLETED,VERIFIED,CANCELLED',
            'requester_id' => 'sometimes|integer|exists:users,id',
            'contributor_id' => 'sometimes|integer|exists:users,id'
        ]);

        // Track changes
        $changes = [];
        foreach (['title', 'description', 'status', 'requester_id', 'contributor_id'] as $field) {
            if ($request->has($field) && $task->$field !== $request->$field) {
                $changes[] = "$field changed from '{$task->$field}' to '{$request->$field}'";
            }
        }

        // Update task
        $task->update($validated);

        // Log audit changes
        foreach ($changes as $change) {
            AuditLog::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'action' => $change
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully.',
            'data' => [
                'task' => $task,
                'changes' => $changes
            ]
        ], 200);
    }

}
