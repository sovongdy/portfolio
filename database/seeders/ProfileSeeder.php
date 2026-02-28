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
                'name' => 'Moun Sovongdy',
                'date_of_birth' => '2001-Feb-16',
                'place_of_birth' => 'Trapeng Veng, Srayov, Steong Sen,Kampong Thom, Cambodia',
                'current_address' => 'Sambur, Dangkao, Dangkao, Phnom Penh, Cambodia',
                'marital_status' => 'Single',
                'gender' => 'Male',
                'headline' => 'Full-Stack Engineer',
                'status' => 'Open to opportunities',
                'location' => 'Phnom Penh, Cambodia',
                'bio' => 'I’m a Full Stack Developer with experience in building modern web and mobile applications. I work with HTML, CSS, Tailwind CSS, JavaScript, Vue.js, Laravel, Flutter, MySQL, and Firebase to create clean, efficient, and user-friendly solutions.',
                'email' => 'sovongdy.m@gmail.com',
                'phone' => '(011|098) 425 717 ',
                'logo_url' => '/images/moun_sovongdy_blog.png',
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
            ['platform' => 'YouTube', 'url' => 'https://www.youtube.com/channel/yourname'],
        ];

        foreach ($defaultLinks as $index => $link) {
            SocialLink::updateOrCreate(
                ['profile_id' => $profile->id, 'platform' => $link['platform']],
                ['url' => $link['url'], 'label' => $link['platform'], 'sort_order' => $index]
            );
        }
    }
}
