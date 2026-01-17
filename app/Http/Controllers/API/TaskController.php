<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index()
    {
        $tasks = Task::with('project', 'user')->get();
        
        return response()->json([
            'message' => 'Tasks retrieved successfully',
            'data' => $tasks,
        ]);
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,completed',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task->load('project', 'user'),
        ], 201);
    }

    /**
     * Display the specified task.
     */
    public function show(string $id)
    {
        $task = Task::with('project', 'user')->findOrFail($id);

        return response()->json([
            'message' => 'Task retrieved successfully',
            'data' => $task,
        ]);
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'project_id' => 'sometimes|required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,completed',
        ]);

        $task->update($validated);

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => $task->load('project', 'user'),
        ]);
    }

    /**
     * Remove the specified task.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ]);
    }

    /**
     * Get tasks assigned to the authenticated user.
     */
    public function myTasks(Request $request)
    {
        $tasks = Task::with('project')
            ->where('assigned_to', $request->user()->id)
            ->get();

        return response()->json([
            'message' => 'Your tasks retrieved successfully',
            'data' => $tasks,
        ]);
    }

    /**
     * Mark a task as complete.
     */
    public function markComplete(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        // Ensure the task is assigned to the authenticated user
        if ($task->assigned_to !== $request->user()->id) {
            return response()->json([
                'message' => 'You can only complete tasks assigned to you',
            ], 403);
        }

        $task->update(['status' => 'completed']);

        return response()->json([
            'message' => 'Task marked as completed',
            'data' => $task->load('project', 'user'),
        ]);
    }
}
