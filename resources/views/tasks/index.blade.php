<h1>My Tasks</h1>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<!-- Add Task -->
<form method="POST" action="{{ route('tasks.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Task Title" required>
    <textarea name="description" placeholder="Task Description"></textarea>
    <input type="date" name="due_date">
    <select name="status">
        <option value="pending" selected>Pending</option>
        <option value="completed">Completed</option>
    </select>
    <input type="number" name="category_id" placeholder="Category ID (optional)">
    <button type="submit">Add Task</button>
</form>

<hr>

<!-- List Tasks -->
<ul>
@foreach($tasks as $task)
    <li>
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')
            <input type="text" name="title" value="{{ $task->title }}" required>
            <input type="text" name="description" value="{{ $task->description }}">
            <input type="date" name="due_date" value="{{ $task->due_date }}">
            <select name="status">
                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            <input type="number" name="category_id" value="{{ $task->category_id }}">
            <button type="submit">Update</button>
        </form>

        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>
