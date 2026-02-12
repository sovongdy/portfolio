<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            ['title' => 'Building a Better Developer Workflow', 'slug' => 'building-a-better-developer-workflow'],
            ['title' => 'What I Learned from Shipping Fast', 'slug' => 'what-i-learned-from-shipping-fast'],
            ['title' => 'Designing Clean Admin Dashboards', 'slug' => 'designing-clean-admin-dashboards'],
            ['title' => 'How I Structure Laravel Projects', 'slug' => 'how-i-structure-laravel-projects'],
            ['title' => 'Practical Vue 3 Patterns for CRUD', 'slug' => 'practical-vue-3-patterns-for-crud'],
            ['title' => 'Writing Maintainable API Controllers', 'slug' => 'writing-maintainable-api-controllers'],
            ['title' => 'Working with Tailwind at Scale', 'slug' => 'working-with-tailwind-at-scale'],
            ['title' => 'From Idea to Production in One Week', 'slug' => 'from-idea-to-production-in-one-week'],
            ['title' => 'Improving UX with Small Details', 'slug' => 'improving-ux-with-small-details'],
            ['title' => 'My Resume Timeline Strategy', 'slug' => 'my-resume-timeline-strategy'],
            ['title' => 'Deploying Laravel Apps Smoothly', 'slug' => 'deploying-laravel-apps-smoothly'],
            ['title' => 'Lessons from Real Client Projects', 'slug' => 'lessons-from-real-client-projects'],
        ];

        foreach ($posts as $index => $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'profile_id' => 1,
                    'title' => $post['title'],
                    'excerpt' => 'A short practical note based on my development experience and project delivery.',
                    'content' => "This is sample content for \"{$post['title']}\".\n\nYou can edit this post from admin panel and replace it with your real article.",
                    'status' => 'published',
                    'published_at' => now()->subDays(12 - $index),
                ]
            );
        }
    }
}
