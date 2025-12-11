<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\News::create([
            'title' => 'New Platform Features Released',
            'description' => 'We\'re excited to announce the release of our latest platform updates with enhanced performance and new capabilities.',
            'category' => 'Release',
            'published_date' => now()->subDays(1),
            'color' => 'blue',
        ]);

        \App\Models\News::create([
            'title' => '1 Million Users Milestone',
            'description' => 'We\'ve reached an incredible milestone with over 1 million active users on our platform. Thank you for your support!',
            'category' => 'Success',
            'published_date' => now()->subDays(3),
            'color' => 'green',
        ]);

        \App\Models\News::create([
            'title' => 'Enhanced Security Features',
            'description' => 'We\'ve implemented advanced security protocols to better protect your data and ensure maximum privacy.',
            'category' => 'Security',
            'published_date' => now()->subDays(6),
            'color' => 'orange',
        ]);
    }
}
