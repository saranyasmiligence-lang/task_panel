@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">Create Task</div>
    <div class="card-body">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Task Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Task Description</label>
                <textarea name="description" id="description" rows="5" class="form-control" required></textarea>
            </div>

            @if(auth()->user()->role === 'admin')

                <div class="mb-3">
                    <label for="requester_id" class="form-label">Requester</label>
                    <select name="requester_id" id="requester_id" class="form-select" required>
                        <option value="">-- None --</option>
                        @foreach($users as $user)
                            @if($user->role === 'requester')
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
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
                                <option value="{{ $user->id }}" >{{ $user->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            @endif

            <button type="submit" class="btn btn-success">Create Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
