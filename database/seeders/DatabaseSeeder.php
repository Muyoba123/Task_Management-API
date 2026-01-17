<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Employee User
        $employee = User::create([
            'name' => 'Employee User',
            'email' => 'employee@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'employee',
        ]);

        // Create 5 Projects
        $projects = \App\Models\Project::factory(5)->create();

        // Create 10 Tasks and assign them
        foreach ($projects as $project) {
            // Assign employee to project
            $project->users()->attach($employee->id);

            // Create 2 tasks per project
            \App\Models\Task::create([
                'project_id' => $project->id,
                'name' => 'Task 1 for ' . $project->name,
                'description' => 'First task description',
                'status' => 'pending',
                'assigned_to' => $employee->id,
            ]);

             \App\Models\Task::create([
                'project_id' => $project->id,
                'name' => 'Task 2 for ' . $project->name,
                'description' => 'Second task description',
                'status' => 'completed',
                'assigned_to' => $employee->id,
            ]);
        }
    }
}
