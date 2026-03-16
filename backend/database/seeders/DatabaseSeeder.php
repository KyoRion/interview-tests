<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create regular users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create sample tasks
        $tasks = [
            [
                'title' => 'Set up project repository',
                'description' => 'Initialize the Git repository and set up the project structure with Laravel and Vue.',
                'status' => 'done',
                'assigned_to' => $admin->id,
                'due_date' => now()->subDays(5)->format('Y-m-d'),
            ],
            [
                'title' => 'Design database schema',
                'description' => 'Create the database schema for users and tasks tables with proper relationships.',
                'status' => 'done',
                'assigned_to' => $user1->id,
                'due_date' => now()->subDays(3)->format('Y-m-d'),
            ],
            [
                'title' => 'Implement user authentication',
                'description' => 'Set up Laravel Sanctum for API token authentication with login/logout endpoints.',
                'status' => 'in_progress',
                'assigned_to' => $user1->id,
                'due_date' => now()->addDays(2)->format('Y-m-d'),
            ],
            [
                'title' => 'Build task CRUD API',
                'description' => 'Create REST API endpoints for tasks: list, create, update, delete with proper validation.',
                'status' => 'in_progress',
                'assigned_to' => $user2->id,
                'due_date' => now()->addDays(3)->format('Y-m-d'),
            ],
            [
                'title' => 'Create Vue frontend layout',
                'description' => 'Set up the Vue 3 SPA with Vuetify 3, router, and base layout components.',
                'status' => 'todo',
                'assigned_to' => $user2->id,
                'due_date' => now()->addDays(5)->format('Y-m-d'),
            ],
            [
                'title' => 'Implement task list page',
                'description' => 'Build the tasks list page with data table, pagination, status filter, and title search.',
                'status' => 'todo',
                'assigned_to' => $user1->id,
                'due_date' => now()->addDays(7)->format('Y-m-d'),
            ],
            [
                'title' => 'Create task form component',
                'description' => 'Build a reusable task form component for creating and editing tasks.',
                'status' => 'todo',
                'assigned_to' => $user2->id,
                'due_date' => now()->addDays(8)->format('Y-m-d'),
            ],
            [
                'title' => 'Write API documentation',
                'description' => 'Document all API endpoints with request/response examples in the README.',
                'status' => 'todo',
                'assigned_to' => $admin->id,
                'due_date' => now()->addDays(10)->format('Y-m-d'),
            ],
            [
                'title' => 'Add role-based access control',
                'description' => 'Implement policies and middleware to enforce admin vs user permissions.',
                'status' => 'in_progress',
                'assigned_to' => $admin->id,
                'due_date' => now()->addDays(1)->format('Y-m-d'),
            ],
            [
                'title' => 'Deploy to staging',
                'description' => 'Set up the staging environment and deploy the application for testing.',
                'status' => 'todo',
                'assigned_to' => $user1->id,
                'due_date' => null,
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::create($taskData);
        }
    }
}
