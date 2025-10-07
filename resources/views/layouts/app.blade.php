<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSRF Token for AJAX if needed --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('tasks.index') }}">Task Portal</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                @if( auth()->check())
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item" style="{{ auth()->user()->role !== 'admin' ? 'display:none' : ''; }}"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('tasks.index') }}">Tasks</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('tasks.create') }}">New Task</a></li>
                @endif

                <li class="nav-item">
                    <a id="loginLink" class="nav-link" href="{{ route('login.page') }}">Login</a>
                </li>
                <li class="nav-item" id="logoutLink" style="display: none;">
                    <a class="nav-link" href="#">Logout</a>
                    <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    const token = {{ auth()->check() }} ??localStorage.getItem("jwt_token");

    if (token) {
        $("#loginLink").hide();
        $("#logoutLink").show();
    } else {
        $("#loginLink").show();
        $("#logoutLink").hide();
    }

    $("#logoutLink").on("click", function (e) {
        $("#logoutLink").on("click", function (e) {
            e.preventDefault();
            $("#logoutForm").submit();
        });
        // e.preventDefault();
        // localStorage.removeItem("jwt_token");
        // window.location.href = "{{ route('login.page') }}";
    });
});
</script>

</body>
</html>
