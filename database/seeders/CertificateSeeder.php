<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Laravel Web Development', 'issuer' => 'Udemy'],
            ['title' => 'Vue 3 Frontend Essentials', 'issuer' => 'Coursera'],
            ['title' => 'MySQL Database Design', 'issuer' => 'Google'],
            ['title' => 'REST API Design Fundamentals', 'issuer' => 'Pluralsight'],
        ];

        foreach ($items as $index => $item) {
            Certificate::updateOrCreate(
                ['profile_id' => 1, 'title' => $item['title']],
                [
                    'issuer' => $item['issuer'],
                    'issued_at' => now()->subMonths(8 - $index)->startOfMonth()->toDateString(),
                    'credential_id' => 'CERT-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'credential_url' => 'https://example.com/certificates/' . ($index + 1),
                    'description' => 'Completed training and validated practical skills for real project implementation.',
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}

