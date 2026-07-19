<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            ['title' => 'Setup project repository', 'description' => 'Initialize git repo and setup remote', 'status' => 'completed', 'priority' => 'high', 'due_date' => now()->subDays(2)],
            ['title' => 'Design database schema', 'description' => 'Create ERD and plan tables', 'status' => 'completed', 'priority' => 'high', 'due_date' => now()->subDay()],
            ['title' => 'Build authentication system', 'description' => 'Implement login and registration', 'status' => 'in_progress', 'priority' => 'high', 'due_date' => now()->addDays(3)],
            ['title' => 'Create dashboard UI', 'description' => 'Design and implement the main dashboard', 'status' => 'in_progress', 'priority' => 'medium', 'due_date' => now()->addDays(5)],
            ['title' => 'Write API documentation', 'description' => 'Document all API endpoints', 'status' => 'pending', 'priority' => 'low', 'due_date' => now()->addDays(7)],
            ['title' => 'Performance optimization', 'description' => 'Optimize queries and caching', 'status' => 'pending', 'priority' => 'medium', 'due_date' => now()->addDays(10)],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
