<?php

namespace Tests\Feature;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Showcase\Pages\CreateShowcaseItem;
use App\Models\User;
use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\ShowcaseItem;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SiteDefaultsSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(SiteDefaultsSeeder::class);
        $this->seed(ContentSeeder::class);
        Filament::setCurrentPanel('admin');
    }

    private function editor(): User
    {
        return User::factory()->create()->assignRole('editor');
    }

    private function superAdmin(): User
    {
        return User::factory()->create()->assignRole('super-admin');
    }

    public function test_editor_can_open_all_content_pages(): void
    {
        $editor = $this->editor();

        foreach (['showcase-items', 'showcase-items/create', 'articles', 'articles/create', 'doc-pages', 'doc-pages/create',
            'media', 'categories', 'tags', 'homepage-sections'] as $path) {
            $this->actingAs($editor)->get("/admin/$path")->assertOk();
        }
    }

    public function test_editor_cannot_open_site_settings(): void
    {
        $this->actingAs($this->editor())->get('/admin/settings')->assertForbidden();
    }

    public function test_super_admin_can_open_site_settings(): void
    {
        $this->actingAs($this->superAdmin())->get('/admin/settings')->assertOk();
    }

    public function test_sample_items_show_in_the_list_and_can_be_edited(): void
    {
        $editor = $this->editor();
        $item = ShowcaseItem::where('title', 'RedRose WiFi')->firstOrFail();

        $this->actingAs($editor)->get('/admin/showcase-items')->assertOk()->assertSee('RedRose WiFi');
        $this->actingAs($editor)->get("/admin/showcase-items/{$item->id}/edit")->assertOk();
    }

    public function test_editor_can_publish_a_new_project_from_the_admin(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(CreateShowcaseItem::class)
            ->fillForm([
                'type' => 'bot',
                'title' => 'Invoice Bot',
                'slug' => 'invoice-bot',
                'tagline' => 'Makes invoices in Telegram',
                'state' => 'beta',
                'status' => 'published',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $item = ShowcaseItem::where('slug', 'invoice-bot')->firstOrFail();
        $this->assertSame('bot', $item->type);
        $this->assertTrue($item->isPublished());
        $this->assertTrue(ShowcaseItem::published()->whereKey($item->id)->exists());
    }

    public function test_editor_can_write_a_blog_article_as_draft(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(CreateArticle::class)
            ->fillForm([
                'title' => 'My first post',
                'slug' => 'my-first-post',
                'excerpt' => 'Short summary',
                'status' => 'draft',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $article = Article::where('slug', 'my-first-post')->firstOrFail();
        $this->assertFalse($article->isPublished());
        $this->assertFalse(Article::published()->whereKey($article->id)->exists());
    }
}
