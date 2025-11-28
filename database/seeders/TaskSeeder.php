<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Project;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();

        $tasks = [
            // Website Redesign tasks
            [
                'name' => 'Create wireframes and mockups',
                'priority' => 'high',
                'project_id' => 1,
                'sort_order' => 1
            ],
            [
                'name' => 'Set up development environment',
                'priority' => 'high',
                'project_id' => 1,
                'sort_order' => 2
            ],
            [
                'name' => 'Implement responsive layout',
                'priority' => 'medium',
                'project_id' => 1,
                'sort_order' => 3
            ],
            [
                'name' => 'Content migration from old site',
                'priority' => 'medium',
                'project_id' => 1,
                'sort_order' => 4
            ],
            [
                'name' => 'SEO optimization',
                'priority' => 'low',
                'project_id' => 1,
                'sort_order' => 5
            ],

            // Mobile App Development tasks
            [
                'name' => 'Define app requirements and features',
                'priority' => 'high',
                'project_id' => 2,
                'sort_order' => 1
            ],
            [
                'name' => 'Create app design and user flow',
                'priority' => 'high',
                'project_id' => 2,
                'sort_order' => 2
            ],
            [
                'name' => 'Set up React Native environment',
                'priority' => 'medium',
                'project_id' => 2,
                'sort_order' => 3
            ],
            [
                'name' => 'Implement user authentication',
                'priority' => 'medium',
                'project_id' => 2,
                'sort_order' => 4
            ],
            [
                'name' => 'App store deployment',
                'priority' => 'low',
                'project_id' => 2,
                'sort_order' => 5
            ],

            // API Integration tasks
            [
                'name' => 'Research available APIs',
                'priority' => 'high',
                'project_id' => 3,
                'sort_order' => 1
            ],
            [
                'name' => 'Create API documentation',
                'priority' => 'medium',
                'project_id' => 3,
                'sort_order' => 2
            ],
            [
                'name' => 'Implement error handling',
                'priority' => 'medium',
                'project_id' => 3,
                'sort_order' => 3
            ],
            [
                'name' => 'Write unit tests for API calls',
                'priority' => 'low',
                'project_id' => 3,
                'sort_order' => 4
            ],

            // Database Optimization tasks
            [
                'name' => 'Analyze slow queries',
                'priority' => 'high',
                'project_id' => 4,
                'sort_order' => 1
            ],
            [
                'name' => 'Add database indexes',
                'priority' => 'high',
                'project_id' => 4,
                'sort_order' => 2
            ],
            [
                'name' => 'Optimize N+1 queries',
                'priority' => 'medium',
                'project_id' => 4,
                'sort_order' => 3
            ],

            // User Authentication tasks
            [
                'name' => 'Design user roles and permissions',
                'priority' => 'high',
                'project_id' => 5,
                'sort_order' => 1
            ],
            [
                'name' => 'Implement password reset functionality',
                'priority' => 'medium',
                'project_id' => 5,
                'sort_order' => 2
            ],
            [
                'name' => 'Add two-factor authentication',
                'priority' => 'low',
                'project_id' => 5,
                'sort_order' => 3
            ]
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
