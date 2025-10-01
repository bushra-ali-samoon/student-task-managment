<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Auth::guard('student')->user()->tasks;
        return view('tasks.index', compact('tasks'));
    }

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
        'status' => 'nullable|in:pending,completed',
        'category_id' => 'nullable|exists:categories,id',
    ]);

    // yeh naya code
    $task = new Task($request->all());
    $task->student_id = Auth::guard('student')->id(); // logged-in student ka id save
    $task->save();

    return response()->json([
        'success' => true,
        'message' => 'Task added successfully',
        'task' => $task
    ]);
}


    public function update(Request $request, Task $task)
{
    $this->authorizeTask($task);

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
        'status' => 'nullable|in:pending,completed',
        'category_id' => 'nullable|exists:categories,id',
    ]);

    $task->update($request->all());

    return response()->json([
        'success' => true,
        'message' => 'Task updated successfully',
        'task' => $task
    ]);
}

    
    public function destroy(Task $task)
{
    $this->authorizeTask($task);
    $task->delete();

    return response()->json([
        'success' => true,
        'message' => 'Task deleted successfully'
    ]);
}
 private function authorizeTask(Task $task)
    {
        if ($task->student_id !== Auth::guard('student')->id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
