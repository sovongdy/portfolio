<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'POS System for Retail Store',
            'Kitchen Display Module for Restaurant',
            'Inventory Sync Automation',
            'Portfolio CMS with Admin SPA',
            'Resume Timeline Experience Builder',
            'Blog Publishing Workflow',
            'Customer Support Ticket Dashboard',
            'Sales Report Export Service',
            'Internal HR Attendance Tool',
            'Project Delivery QA Checklist',
        ];

        foreach ($items as $index => $title) {
            Achievement::updateOrCreate(
                ['profile_id' => 1, 'title' => $title],
                [
                    'summary' => 'Delivered and improved project quality with clean implementation, better UX, and stable production deployment.',
                    'project_url' => 'https://example.com/projects/' . ($index + 1),
                    'achieved_at' => now()->subMonths(10 - $index)->startOfMonth()->toDateString(),
                    'sort_order' => $index + 1,
                    'status' => 'published',
                ]
            );
        }
    }
}
