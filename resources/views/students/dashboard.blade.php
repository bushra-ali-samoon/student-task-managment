<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <!-- Welcome -->
    <div class="mb-4 text-center">
        <h1 class="fw-bold">👋 Welcome, {{ $student->name }}</h1>
        <p class="text-muted">This is your dashboard</p>
    </div>

    <div class="row">
        <!-- Tasks Section -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">📋 My Tasks</div>
                <div class="card-body">
                    @if($tasks->count())
                        <ul class="list-group">
                            @foreach($tasks as $task)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $task->title }}</strong><br>
                                        <small class="text-muted">{{ $task->description }}</small>
                                    </div>
                                    <span class="badge bg-{{ $task->status == 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No tasks found.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Students Section -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-dark text-white">👩‍🎓 All Students</div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach($students as $s)
                            <li class="list-group-item">{{ $s->name }} ({{ $s->email }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Button -->
    <div class="text-center mt-4">
        <form method="POST" action="{{ route('student.logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">🚪 Logout</button>
        </form>
    </div>
</div>

</body>
</html>
