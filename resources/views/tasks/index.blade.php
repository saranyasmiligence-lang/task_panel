@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
</div>

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Requester</th>
            <th>Contributor</th>
            <th>Creator</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>
                <span class="badge bg-info">{{ $task->status }}</span>
            </td>
            <td>{{ $task->requester->name }}</td>
            <td>{{ $task->contributor->name }}</td>
            <td>{{ $task->creator->name }}</td>
            <td>
                <a href="{{ route('tasks.show',$task) }}" class="btn btn-sm btn-outline-primary">Add Comments</a>
                @if(auth()->user()->role === 'admin' || auth()->user()->id === $task->requester_id || (auth()->user()->role === 'requester' && $task->status == 'OPEN'))
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No tasks found.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
