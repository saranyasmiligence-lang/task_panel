{{-- @extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-dark text-white">
                <span id="taskTitle"></span>
                <span class="badge bg-warning text-dark ms-2" id="taskStatus"></span>
            </div>
            <div class="card-body">
                <p id="taskDescription"></p>
                <p><strong>Requester:</strong> <span id="taskRequester"></span></p>
            </div>
        </div>

        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-primary text-white">Comments</div>
            <div class="card-body">
                <ul class="list-group mb-3" id="commentsList"></ul>

                <form id="commentForm">
                    <div class="mb-3">
                        <textarea name="content" id="commentContent" rows="3" class="form-control" placeholder="Add a comment..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success">Add Comment</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-dark">Audit Log</div>
            <div class="card-body">
                <ul class="list-group" id="auditList"></ul>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    const token = localStorage.getItem("jwt_token");
    if (!token) {
        window.location.href = "{{ route('login.page') }}";
        return;
    }

    const taskId = "{{ $task->id }}";

    // Load Task Details
    $.ajax({
        url: `/api/tasks/${taskId}`,
        method: "GET",
        headers: { "Authorization": "Bearer " + token },
        success: function (task) {
            $("#taskTitle").text(task.title);
            $("#taskStatus").text(task.status);
            $("#taskDescription").text(task.description);
            $("#taskRequester").text(task.requester ? task.requester.name : '');

            // Comments
            let commentsList = $("#commentsList");
            commentsList.empty();
            if (task.comments.length > 0) {
                $.each(task.comments, function (i, c) {
                    commentsList.append(`
                        <li class="list-group-item">
                            <strong>${c.user.name}</strong>
                            <small class="text-muted">${c.created_at}</small>
                            <p class="mb-0">${c.content}</p>
                        </li>
                    `);
                });
            } else {
                commentsList.append('<li class="list-group-item">No comments yet.</li>');
            }

            // Audit Logs
            let auditList = $("#auditList");
            auditList.empty();
            if (task.audits.length > 0) {
                $.each(task.audits, function (i, log) {
                    auditList.append(`
                        <li class="list-group-item">
                            ${log.created_at}<br>
                            <small><strong>${log.user ? log.user.name : 'System'}</strong>: ${log.action}</small>
                        </li>
                    `);
                });
            } else {
                auditList.append('<li class="list-group-item">No logs available.</li>');
            }
        },
        error: function (xhr) {
            if (xhr.status === 401) {
                localStorage.removeItem("jwt_token");
                window.location.href = "{{ route('login.page') }}";
            }
        }
    });

    // Add Comment
    $("#commentForm").on("submit", function (e) {
        e.preventDefault();
        const content = $("#commentContent").val();

        $.ajax({
            url: `/api/tasks/${taskId}/comments`,
            method: "POST",
            headers: {
                "Authorization": "Bearer " + token,
                "Content-Type": "application/json"
            },
            data: JSON.stringify({ content: content }),
            success: function () {
                $("#commentContent").val("");
                location.reload(); // Reload page to fetch new comment
            },
            error: function () {
                alert("Failed to add comment");
            }
        });
    });
});
</script>
@endsection --}}

@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- Task Details -->
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span>{{ $task->title }}</span>
                <!-- Status Dropdown (visible to admin/requester) -->
                @if(in_array(auth()->user()->role, ['admin','requester']))
                    <form method="POST" action="{{ route('tasks.updateStatus', $task) }}">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()" @if(auth()->user()->role === 'requester' && $task->status !== 'OPEN') disabled @endif>
                            <option value="OPEN" @selected($task->status=='OPEN')>OPEN</option>
                            <option value="IN_PROGRESS" @selected($task->status=='IN_PROGRESS')>IN PROGRESS</option>
                            <option value="COMPLETED" @selected($task->status=='COMPLETED')>COMPLETED</option>
                            <option value="VERIFIED" @selected($task->status=='VERIFIED')>VERIFIED</option>
                            <option value="CANCELLED" @selected($task->status=='CANCELLED')>CANCELLED</option>
                        </select>
                    </form>
                @else
                    <span class="badge bg-warning text-dark ms-2">{{ $task->status }}</span>
                @endif
            </div>
            <div class="card-body">
                <p>{{ $task->description }}</p>
                <p><strong>Requester:</strong> {{ $task->requester->name }}</p>
            </div>
        </div>

        <!-- Comments -->
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-primary text-white">Comments</div>
            <div class="card-body">
                <ul class="list-group mb-3">
                    @forelse($task->comments as $c)
                        <li class="list-group-item">
                            <strong>{{ $c->user->name }}</strong>
                            @if($c->attachment)
                                - <a href="{{ asset('storage/'.$c->attachment) }}" target="_blank">View Attachment</a>
                            @endif
                            <br>
                            <small class="text-muted">{{ $c->created_at->format('d M Y H:i') }}</small>
                            <p class="mb-0">{{ $c->content }}</p>
                        </li>
                    @empty
                        <li class="list-group-item">No comments yet.</li>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('tasks.comments.store', $task) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="content" class="form-label">Comment</label>
                        <textarea name="content" id="content" rows="3" class="form-control" placeholder="Add a comment..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="attachment" class="form-label">Attachment (optional)</label>
                        <input type="file" name="attachment" id="attachment" class="form-control"
                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        <small class="text-muted">Allowed: jpg, jpeg, png, pdf, doc, docx (max 5MB)</small>
                    </div>

                    <button type="submit" class="btn btn-sm btn-success">Add Comment</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Audit Log -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-dark">Audit Log</div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse($task->audits as $log)
                        <li class="list-group-item">
                            {{ $log->created_at->format('d M Y H:i') }} <br>
                            <small><strong>{{ $log->user->name ?? 'System' }}</strong>: {{ $log->action }}</small>
                        </li>
                    @empty
                        <li class="list-group-item">No logs available.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
