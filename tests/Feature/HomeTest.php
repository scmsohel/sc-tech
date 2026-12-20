<?php

namespace Tests\Feature;

use App\Modules\Content\Models\HomepageSection;
use Database\Seeders\SiteDefaultsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_text_comes_from_the_admin(): void
    {
        $this->seed(SiteDefaultsSeeder::class);
        HomepageSection::where('key', 'hero')->update(['heading' => "Make It Happen.\nStart Today."]);

        $this->get('/')->assertOk()->assertSee('Make It Happen.')->assertSee('Start Today.');
    }

    public function test_hero_can_be_hidden_from_the_admin(): void
    {
        $this->seed(SiteDefaultsSeeder::class);
        HomepageSection::where('key', 'hero')->update(['is_enabled' => false]);

        $this->get('/')->assertOk()->assertDontSee('Build Smarter.');
    }

    public function test_home_page_loads_with_header_and_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Build Smarter.')
            ->assertSee('Grow Bigger.')
            ->assertSee('Toggle dark mode')
            ->assertSee('Quick Links');
    }
}
