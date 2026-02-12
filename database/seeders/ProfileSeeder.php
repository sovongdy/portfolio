<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Your Name',
                'date_of_birth' => '1998-01-01',
                'place_of_birth' => 'Phnom Penh, Cambodia',
                'current_address' => 'Phnom Penh, Cambodia',
                'marital_status' => 'Single',
                'gender' => 'Male',
                'headline' => 'Full-Stack Engineer',
                'status' => 'Open to opportunities',
                'location' => 'Phnom Penh, Cambodia',
                'bio' => 'Write a short bio about your background, impact, and strengths.',
                'email' => 'you@example.com',
                'phone' => '+855 12 345 678',
                'logo_url' => '/images/logo.png',
            ]
        );

        $defaultLinks = [
            ['platform' => 'Facebook', 'url' => 'https://facebook.com/yourname'],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com/yourname'],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/yourname'],
            ['platform' => 'Threads', 'url' => 'https://www.threads.net/@yourname'],
            ['platform' => 'X', 'url' => 'https://x.com/yourname'],
            ['platform' => 'Telegram', 'url' => 'https://t.me/yourname'],
            ['platform' => 'WhatsApp', 'url' => 'https://wa.me/85512345678'],
            ['platform' => 'TikTok', 'url' => 'https://www.tiktok.com/@yourname'],
            ['platform' => 'GitHub', 'url' => 'https://github.com/yourname'],
        ];

        foreach ($defaultLinks as $index => $link) {
            SocialLink::updateOrCreate(
                ['profile_id' => $profile->id, 'platform' => $link['platform']],
                ['url' => $link['url'], 'label' => $link['platform'], 'sort_order' => $index]
            );
        }
    }
}
