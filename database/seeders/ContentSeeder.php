<?php

namespace Database\Seeders;

use App\Modules\Content\Models\ShowcaseItem;
use Illuminate\Database\Seeder;

/**
 * Three sample items so the admin is not empty, using the images in public/assets/img.
 * Runs only when there are no projects/bots/services yet. Edit or delete them in the admin.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (ShowcaseItem::query()->exists()) {
            return;
        }

        $note = '<p>Sample text. Replace it in Admin &gt; Projects, Bots &amp; Services.</p>';

        $items = [
            [
                'type' => 'project',
                'title' => 'RedRose WiFi',
                'tagline' => 'Advanced WiFi Hotspot Management System',
                'cover_image' => '/assets/img/redrose-wifi-project.png',
            ],
            [
                'type' => 'project',
                'title' => 'Amar Hisab',
                'tagline' => 'Personal Finance Manager App',
                'cover_image' => '/assets/img/amar-hisab-project.png',
            ],
            [
                'type' => 'bot',
                'title' => 'Telegram Bot Suite',
                'tagline' => 'Powerful Telegram Bots Collection',
                'cover_image' => '/assets/img/telegram-bot-project.png',
            ],
        ];

        foreach ($items as $i => $item) {
            ShowcaseItem::create($item + [
                'description' => $note,
                'state' => 'active',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => ($i + 1) * 10,
            ]);
        }
    }
}
