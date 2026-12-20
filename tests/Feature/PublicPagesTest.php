<?php

namespace Tests\Feature;

use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\DocPage;
use App\Modules\Content\Models\HomepageSection;
use App\Modules\Content\Models\ShowcaseItem;
use Database\Seeders\SiteDefaultsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function item(array $attrs = []): ShowcaseItem
    {
        return ShowcaseItem::create($attrs + [
            'type' => 'project',
            'title' => 'Alpha Project',
            'tagline' => 'A tagline',
            'description' => '<p>Hello body</p>',
            'state' => 'active',
            'status' => 'published',
            'is_featured' => true,
        ]);
    }

    public function test_home_shows_published_featured_items_only(): void
    {
        $this->seed(SiteDefaultsSeeder::class);
        $this->item(['title' => 'Visible One']);
        $this->item(['title' => 'Hidden Draft', 'status' => 'draft']);
        $this->item(['title' => 'Future One', 'published_at' => now()->addWeek()]);

        $this->get('/')->assertOk()
            ->assertSee('Visible One')
            ->assertDontSee('Hidden Draft')
            ->assertDontSee('Future One');
    }

    public function test_home_hides_disabled_blocks_and_shows_enabled_gateway(): void
    {
        $this->seed(SiteDefaultsSeeder::class);

        $this->get('/')->assertOk()->assertDontSee('Powerful Payment Solution');

        HomepageSection::where('key', 'gateway')->update(['is_enabled' => true, 'body' => "Secure & Reliable\nDeveloper Friendly API"]);

        $this->get('/')->assertOk()
            ->assertSee('Powerful Payment Solution')
            ->assertSee('Developer Friendly API');
    }

    public function test_home_shows_latest_articles(): void
    {
        $this->seed(SiteDefaultsSeeder::class);
        Article::create(['title' => 'First Post', 'body' => '<p>x</p>', 'status' => 'published']);

        $this->get('/')->assertOk()->assertSee('First Post');
    }

    public function test_lists_are_split_by_type(): void
    {
        $this->item(['title' => 'My Project']);
        $this->item(['title' => 'My Bot', 'type' => 'bot']);
        $this->item(['title' => 'My Service', 'type' => 'service']);

        $this->get('/projects')->assertOk()->assertSee('My Project')->assertDontSee('My Bot');
        $this->get('/bots')->assertOk()->assertSee('My Bot')->assertDontSee('My Service');
        $this->get('/services')->assertOk()->assertSee('My Service')->assertDontSee('My Project');
    }

    public function test_detail_page_shows_item_and_hides_drafts_and_wrong_type(): void
    {
        $item = $this->item(['features' => ['Fast setup', 'Free support'], 'external_url' => 'https://example.com', 'external_label' => 'Open site']);
        $draft = $this->item(['title' => 'Secret Draft', 'status' => 'draft']);

        $this->get('/projects/'.$item->slug)->assertOk()
            ->assertSee('Alpha Project')
            ->assertSee('Hello body')
            ->assertSee('Fast setup')
            ->assertSee('Open site')
            ->assertSee('rel="canonical"', false);

        $this->get('/projects/'.$draft->slug)->assertNotFound();
        $this->get('/bots/'.$item->slug)->assertNotFound();
    }

    public function test_scripts_in_admin_text_are_not_output(): void
    {
        $item = $this->item(['description' => '<p>Safe</p><script>alert(1)</script>']);

        $this->get('/projects/'.$item->slug)->assertOk()
            ->assertSee('Safe')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_blog_list_and_article(): void
    {
        $post = Article::create(['title' => 'Hello World', 'body' => '<p>Article text</p>', 'status' => 'published']);
        $draft = Article::create(['title' => 'Unfinished', 'body' => '<p>x</p>', 'status' => 'draft']);

        $this->get('/blog')->assertOk()->assertSee('Hello World')->assertDontSee('Unfinished');
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('Article text')->assertSee('BlogPosting', false);
        $this->get('/blog/'.$draft->slug)->assertNotFound();
    }

    public function test_docs_index_and_page_with_menu(): void
    {
        $root = DocPage::create(['title' => 'Getting Started', 'body' => '<p>Start here</p>', 'status' => 'published']);
        DocPage::create(['title' => 'Install Guide', 'body' => '<p>Install</p>', 'status' => 'published', 'parent_id' => $root->id]);
        DocPage::create(['title' => 'Hidden Doc', 'body' => '<p>x</p>', 'status' => 'draft', 'parent_id' => $root->id]);

        $this->get('/docs')->assertOk()->assertSee('Getting Started');
        $this->get('/docs/'.$root->slug)->assertOk()
            ->assertSee('Start here')
            ->assertSee('Install Guide')
            ->assertDontSee('Hidden Doc');
    }

    public function test_sitemap_lists_only_published_pages(): void
    {
        $item = $this->item();
        $draft = $this->item(['title' => 'Draft Thing', 'status' => 'draft']);

        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('/projects/'.$item->slug, false)
            ->assertDontSee($draft->slug, false);

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('sitemap.xml');
    }

    public function test_static_pages_and_404(): void
    {
        $this->get('/contact')->assertOk();
        $this->get('/store')->assertOk()->assertSee('Coming soon');
        $this->get('/no-such-page')->assertNotFound();
    }
}
