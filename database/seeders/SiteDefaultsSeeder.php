<?php

namespace Database\Seeders;

use App\Modules\Content\Models\HomepageSection;
use App\Modules\Settings\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Creates the editable settings and homepage blocks.
 * Safe to run many times: existing rows (and the owner's edits) are never overwritten.
 */
class SiteDefaultsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['site_tagline', 'Tagline (under the logo)', 'general', 'text', 'Innovate · Automate · Grow'],
            ['footer_text', 'Footer text', 'general', 'textarea', 'Building a smarter digital future with innovative solutions.'],
            ['contact_email', 'Contact email', 'contact', 'email', null],
            ['contact_phone', 'Contact phone', 'contact', 'text', null],
            ['social_github', 'GitHub link', 'social', 'url', null],
            ['social_telegram', 'Telegram link', 'social', 'url', null],
            ['social_facebook', 'Facebook link', 'social', 'url', null],
            ['social_youtube', 'YouTube link', 'social', 'url', null],
            ['store_enabled', 'Open the digital store (visitors can buy)', 'store', 'toggle', '0'],
            ['store_bkash_number', 'bKash number for payments', 'store', 'text', null],
            ['store_nagad_number', 'Nagad number for payments', 'store', 'text', null],
            ['store_rocket_number', 'Rocket number for payments', 'store', 'text', null],
            ['store_payment_note', 'Extra payment note shown to buyers', 'store', 'textarea', null],
        ];

        foreach ($settings as [$key, $label, $group, $type, $value]) {
            Setting::firstOrCreate(['key' => $key], [
                'label' => $label,
                'group' => $group,
                'type' => $type,
                'value' => $value,
            ]);
        }

        // Blocks follow the approved design. Blocks for features that do not exist yet
        // (gateway, store, testimonial) start hidden: switch them on when they are real.
        $sections = [
            ['hero', 'Hero (top of the page)', true, [
                'eyebrow' => 'Welcome to SC Tech',
                'heading' => "Build Smarter.\nGrow Bigger.",
                'subheading' => 'Your all-in-one digital platform for Projects, Bots, Services, Digital Products and more. Explore our ecosystem and turn ideas into reality.',
                'button_text' => 'Explore Our Projects',
                'button_url' => '/projects',
                'secondary_button_text' => null,
                'secondary_button_url' => null,
                'image' => '/assets/img/sc-tech-hero-laptop.png',
            ]],
            ['featured_projects', 'Featured projects', true, [
                'heading' => 'Featured Projects',
                'subheading' => 'Explore some of our popular projects and services',
                'button_text' => 'View All Projects',
                'button_url' => '/projects',
            ]],
            ['gateway', 'Central Payment Gateway banner', false, [
                'eyebrow' => 'Powerful Payment Solution',
                'heading' => 'Central Payment Gateway',
                'subheading' => 'Start accepting payments with our secure & reliable payment gateway. Use our API in your own projects.',
                'button_text' => 'Explore Payment API',
                'button_url' => '/contact',
                'image' => '/assets/img/payment-gateway.png',
            ]],
            ['latest_blog', 'Latest blog & updates', true, [
                'heading' => 'Latest Blog & Updates',
                'button_text' => 'View All Articles',
                'button_url' => '/blog',
            ]],
            ['store', 'Digital store', false, [
                'heading' => 'Digital Store',
                'button_text' => 'View Store',
                'button_url' => '/store',
                'image' => '/assets/img/store-premium-script-pack.png',
            ]],
            ['testimonial', 'Testimonial', false, [
                'heading' => 'What Our Users Say',
                'body' => '',
                'subheading' => '',
            ]],
            ['cta', 'Call to action (bottom)', true, [
                'heading' => 'Ready to Start Your Next Project?',
                'subheading' => "Let's build something amazing together with SC Tech.",
                'button_text' => 'Get Started',
                'button_url' => '/contact',
            ]],
        ];

        foreach ($sections as $i => [$key, $name, $enabled, $content]) {
            HomepageSection::firstOrCreate(['key' => $key], array_merge($content, [
                'name' => $name,
                'is_enabled' => $enabled,
                'sort_order' => ($i + 1) * 10,
            ]));
        }
    }
}
