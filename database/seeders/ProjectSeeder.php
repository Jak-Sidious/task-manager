<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;


class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Website Redesign',
                'description' => 'Complete overhaul of company website with modern design and improved UX.'
            ],
            [
                'name' => 'Mobile App Development',
                'description' => 'Development of cross-platform mobile application for customer engagement.'
            ],
            [
                'name' => 'API Integration',
                'description' => 'Integration with third-party APIs for enhanced functionality.'
            ],
            [
                'name' => 'Database Optimization',
                'description' => 'Performance improvements and optimization of existing database queries.'
            ],
            [
                'name' => 'User Authentication System',
                'description' => 'Implementation of secure user authentication with role-based access control.'
            ]
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
