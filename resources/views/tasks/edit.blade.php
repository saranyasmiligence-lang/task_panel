@extends('layouts.app')

@section('content')
<h2>Edit Task</h2>

<form method="POST" action="{{ route('tasks.update', $task) }}">
    @csrf
    @method('PUT')

    {{-- Title --}}
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title"
               value="{{ old('title', $task->title) }}"
               class="form-control"
               required
               {{-- Disable if requester and task is IN_PROGRESS or beyond --}}
               @if(auth()->user()->role === 'requester' && $task->status !== 'OPEN') disabled @endif>
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="5"
                  class="form-control"
                  required
                  @if(auth()->user()->role === 'requester' && $task->status !== 'OPEN') disabled @endif>{{ old('description', $task->description) }}</textarea>
    </div>

    {{-- Status (only admin can edit) --}}
    @if(auth()->user()->role === 'admin')
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                @foreach(['OPEN','IN_PROGRESS','COMPLETED','VERIFIED','CANCELLED'] as $status)
                    <option value="{{ $status }}" @selected($task->status == $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="requester_id" class="form-label">Requester</label>
            <select name="requester_id" id="requester_id" class="form-select" required>
                @foreach($users as $user)
                    @if($user->role === 'requester')
                        <option value="{{ $user->id }}" @selected($task->requester_id == $user->id)>{{ $user->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="contributor_id" class="form-label">Contributor</label>
            <select name="contributor_id" id="contributor_id" class="form-select">
                <option value="">-- None --</option>
                @foreach($users as $user)
                    @if($user->role === 'contributor')
                        <option value="{{ $user->id }}" @selected($task->contributor_id == $user->id)>{{ $user->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
    @endif

    {{-- Submit buttons --}}
    <button type="submit" class="btn btn-success"
            @if(auth()->user()->role === 'requester' && $task->status !== 'OPEN') disabled @endif>
        Update Task
    </button>
    <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">Cancel</a>
</form>

{{-- Optional: Show message if requester cannot edit --}}
@if(auth()->user()->role === 'requester' && $task->status !== 'OPEN')
    <div class="alert alert-warning mt-3">
        You cannot edit this task because it is already {{ $task->status }}.
    </div>
@endif
@endsection
