<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index()
    {
        $projects = Project::with('tasks', 'users')->get();
        
        return response()->json([
            'message' => 'Projects retrieved successfully',
            'data' => $projects,
        ]);
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'message' => 'Project created successfully',
            'data' => $project,
        ], 201);
    }

    /**
     * Display the specified project.
     */
    public function show(string $id)
    {
        $project = Project::with('tasks', 'users')->findOrFail($id);

        return response()->json([
            'message' => 'Project retrieved successfully',
            'data' => $project,
        ]);
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated successfully',
            'data' => $project,
        ]);
    }

    /**
     * Remove the specified project.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully',
        ]);
    }

    /**
     * Assign an employee to a project.
     */
    public function assignEmployee(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Check if user is already assigned
        if ($project->users()->where('user_id', $validated['user_id'])->exists()) {
            return response()->json([
                'message' => 'Employee is already assigned to this project',
            ], 400);
        }

        $project->users()->attach($validated['user_id']);

        return response()->json([
            'message' => 'Employee assigned to project successfully',
            'data' => $project->load('users'),
        ]);
    }

    /**
     * Remove an employee from a project.
     */
    public function removeEmployee(string $projectId, string $userId)
    {
        $project = Project::findOrFail($projectId);

        // Check if user is assigned to the project
        if (!$project->users()->where('user_id', $userId)->exists()) {
            return response()->json([
                'message' => 'Employee is not assigned to this project',
            ], 400);
        }

        $project->users()->detach($userId);

        return response()->json([
            'message' => 'Employee removed from project successfully',
        ]);
    }

    /**
     * Get project progress percentage based on completed tasks.
     */
    public function getProgress(string $id)
    {
        $project = Project::with('tasks')->findOrFail($id);

        $totalTasks = $project->tasks->count();
        
        if ($totalTasks === 0) {
            return response()->json([
                'message' => 'Project progress retrieved successfully',
                'data' => [
                    'project_id' => $project->id,
                    'project_name' => $project->name,
                    'total_tasks' => 0,
                    'completed_tasks' => 0,
                    'progress_percentage' => 0,
                ],
            ]);
        }

        $completedTasks = $project->tasks->where('status', 'completed')->count();
        $progressPercentage = round(($completedTasks / $totalTasks) * 100, 2);

        return response()->json([
            'message' => 'Project progress retrieved successfully',
            'data' => [
                'project_id' => $project->id,
                'project_name' => $project->name,
                'total_tasks' => $totalTasks,
                'completed_tasks' => $completedTasks,
                'pending_tasks' => $totalTasks - $completedTasks,
                'progress_percentage' => $progressPercentage,
            ],
        ]);
    }

    /**
     * Get projects assigned to the authenticated employee.
     */
    public function myProjects(Request $request)
    {
        $projects = Project::with('tasks', 'users')
            ->whereHas('users', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->get();

        return response()->json([
            'message' => 'Your projects retrieved successfully',
            'data' => $projects,
        ]);
    }
}
