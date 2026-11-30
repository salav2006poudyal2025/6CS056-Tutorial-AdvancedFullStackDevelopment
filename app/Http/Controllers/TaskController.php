<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;


class TaskController extends Controller
{
    // 1. Get all tasks
    public function index()
    {
        $tasks = Task::all();


        return response()->json($tasks, 200);
    }


    // 2. Create a new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);


        $task = Task::create($validated);


        return response()->json($task, 201);
    }


    // 3. Get a single task
    public function show(Task $task)
    {
        return response()->json($task, 200);
    }


    // 4. Update an existing task
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);


        $task->update($validated);


        return response()->json($task, 200);
    }


    // 5. Delete a task
    public function destroy(Task $task)
    {
        $task->delete();


        return response()->json([
            'message' => 'Task deleted successfully'
        ], 200);
    }
}