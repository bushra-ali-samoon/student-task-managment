<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Page Title -->
            <div class="text-center mb-4">
                <h1 class="fw-bold">📋 My Tasks</h1>
            </div>

            <!-- Success Message -->
            <div id="successMessage"></div>

            <!-- Add Task Form -->
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-primary text-white">➕ Add Task</div>
                <div class="card-body">
                    <form id="addTaskForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Task Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter task title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" placeholder="Enter description"></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Due Date</label>
                                <input type="date" name="due_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending" selected>Pending</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category ID (optional)</label>
                            <input type="number" name="category_id" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Add Task</button>
                    </form>
                </div>
            </div>

            <!-- Task List -->
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white">📌 Task List</div>
                <div class="card-body">
                    @if($tasks->count() > 0)
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Category</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    <tr data-id="{{ $task->id }}">
                                        <td>
                                            <form class="updateTaskForm" data-id="{{ $task->id }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
                                        </td>
                                        <td>
                                                <input type="text" name="description" class="form-control" value="{{ $task->description }}">
                                        </td>
                                        <td>
                                                <input type="date" name="due_date" class="form-control" value="{{ $task->due_date }}">
                                        </td>
                                        <td>
                                                <select name="status" class="form-select">
                                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                </select>
                                        </td>
                                        <td>
                                                <input type="number" name="category_id" class="form-control" value="{{ $task->category_id }}">
                                        </td>
                                        <td class="d-flex">
                                                <button type="submit" class="btn btn-sm btn-warning me-1">Update</button>
                                            </form>

                                            <form class="deleteTaskForm" data-id="{{ $task->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted text-center">No tasks available yet.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    // ✅ Add Task
    $("#addTaskForm").on("submit", function(e){
        e.preventDefault();
        $.ajax({
            url: "{{ route('tasks.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(res){
                $("#successMessage").html('<div class="alert alert-success">'+res.message+'</div>');
                location.reload();
            },
            error: function(err){
                alert("Add failed!");
            }
        });
    });

    // ✅ Update Task
    $(".updateTaskForm").on("submit", function(e){
        e.preventDefault();
        let id = $(this).data("id");
        $.ajax({
            url: "/tasks/" + id,
            method: "POST",
            data: $(this).serialize(),
            success: function(res){
                $("#successMessage").html('<div class="alert alert-info">'+res.message+'</div>');
            },
            error: function(err){
                alert("Update failed!");
            }
        });
    });

    // ✅ Delete Task
    $(".deleteTaskForm").on("submit", function(e){
        e.preventDefault();
        let id = $(this).data("id");
        $.ajax({
            url: "/tasks/" + id,
            method: "POST",
            data: $(this).serialize(),
            success: function(res){
                $("#successMessage").html('<div class="alert alert-danger">'+res.message+'</div>');
                $("tr[data-id='"+id+"']").remove();
            },
            error: function(err){
                alert("Delete failed!");
            }
        });
    });

});
</script>

</body>
</html>
