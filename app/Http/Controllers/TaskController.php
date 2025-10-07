<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index() {
        $user = Auth::user();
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
        return view('tasks.index', compact('tasks'));
    }

    public function create() {
        $user = Auth::user();
        $users = [];

        if ($user->role == 'admin') {
            $users = User::all();
        }
        return view('tasks.create', compact('users'));
    }

    public function store(Request $request) {
        // dd(Auth::user());
        $user = Auth::user();
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => Auth::id(),
            'requester_id' => $user->role == 'admin' ? $request->requester_id : Auth::id(),
            'contributor_id' => $user->role == 'admin' ? $request->contributor_id : Auth::id(),
        ]);

        AuditLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => "Task created"
        ]);

        return redirect()->route('tasks.index');
    }

    public function show(Task $task, $id) {
        // dd($task);
        // $task->load('requester', 'comments.user','audits.user');
        // dd($task);
        $task = Task::with(['requester', 'comments.user', 'audits.user', 'contributor', 'creator'])
                ->findOrFail(intval($id));
        // dd($task);
        return view('tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task) {
        $old = $task->status;
        $task->update(['status' => $request->status]);

        AuditLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => "Status changed from $old to $request->status"
        ]);

        return back();
    }

    public function edit(Task $task)
    {
        // Only allow requester of the task or admin to edit
        $user = auth()->user();
        if ($user->role !== 'admin' && $task->requester_id !== $user->id) {
            abort(403, 'Unauthorized');
        }
        $users = User::all();

        $task->load('requester', 'comments.user','audits.user');
        return view('tasks.edit', compact('task', 'users'));
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $user = auth()->user();

        // Only allow requester of the task or admin to edit
        if ($user->role !== 'admin' && $task->requester_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title' => 'string|max:255',
            'description' => 'string',
            'status' => 'sometimes|in:OPEN,IN_PROGRESS,COMPLETED,VERIFIED,CANCELLED'
        ]);

        // Keep track of changes for audit
        $changes = [];
        foreach (['title', 'description', 'status', 'requester_id', 'contributor_id'] as $field) {
            if ($request->has($field) && $task->$field !== $request->$field) {
                $changes[] = "$field changed from '{$task->$field}' to '{$request->$field}'";
            }
        }

        // Update task
        $task->update($request->only(['title', 'description', 'status', 'requester_id', 'contributor_id']));

        // Log changes
        foreach ($changes as $change) {
            AuditLog::create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'action' => $change
            ]);
        }

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully.');
    }

    public function dashboard()
    {
        if(!auth()->check()) {
            return redirect()->route('login.page');
        }
        $user = auth()->user();

        $query = Task::query();

        if ($user->role === 'requester') {
            $query->where('requester_id', $user->id);
        } elseif ($user->role === 'contributor') {
            $query->where('contributor_id', $user->id);
        }

        $statusCounts = $query->selectRaw('status, COUNT(*) as count')
                            ->groupBy('status')
                            ->pluck('count', 'status');

        $completedTasks = $query->where('status', 'COMPLETED')->get();
        $avgResolutionTime = null;
        if ($completedTasks->count() > 0) {
            $totalHours = $completedTasks->sum(function ($task) {
                return Carbon::parse($task->created_at)->diffInHours($task->updated_at);
            });
            $avgResolutionTime = round($totalHours / $completedTasks->count(), 2);
        }

        return view('dashboard', compact('statusCounts', 'avgResolutionTime'));
    }

}
