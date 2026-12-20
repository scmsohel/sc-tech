<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Modules\Content\Models\Article;
use App\Modules\Content\Models\Category;
use App\Modules\Content\Models\DocPage;
use App\Modules\Content\Models\Media;
use App\Modules\Content\Models\ShowcaseItem;
use App\Modules\Content\Models\Tag;
use App\Modules\Settings\Models\Setting;
use Database\Seeders\ContentSeeder;
use Database\Seeders\SiteDefaultsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_is_created_from_the_title_and_kept_unique(): void
    {
        $a = ShowcaseItem::create(['type' => 'project', 'title' => 'Amar Hisab']);
        $b = ShowcaseItem::create(['type' => 'project', 'title' => 'Amar Hisab']);

        $this->assertSame('amar-hisab', $a->slug);
        $this->assertSame('amar-hisab-2', $b->slug);
    }

    public function test_only_published_items_are_visible_to_visitors(): void
    {
        ShowcaseItem::create(['type' => 'bot', 'title' => 'Draft bot', 'status' => 'draft']);
        ShowcaseItem::create(['type' => 'bot', 'title' => 'Live bot', 'status' => 'published']);
        ShowcaseItem::create(['type' => 'bot', 'title' => 'Scheduled bot', 'status' => 'published', 'published_at' => now()->addDay()]);

        $this->assertSame(['Live bot'], ShowcaseItem::published()->pluck('title')->all());
    }

    public function test_publishing_sets_the_publish_date(): void
    {
        $article = Article::create(['title' => 'Hello', 'status' => 'published']);

        $this->assertNotNull($article->published_at);
        $this->assertTrue($article->isPublished());
    }

    public function test_features_and_gallery_are_stored_as_lists(): void
    {
        $item = ShowcaseItem::create([
            'type' => 'service',
            'title' => 'Setup service',
            'features' => ['Fast', 'Secure'],
            'gallery' => ['showcase/gallery/a.png'],
        ]);

        $this->assertSame(['Fast', 'Secure'], $item->fresh()->features);
        $this->assertCount(1, $item->fresh()->gallery);
    }

    public function test_image_urls_work_for_uploaded_files_and_files_in_public(): void
    {
        $uploaded = ShowcaseItem::create(['type' => 'project', 'title' => 'A', 'cover_image' => 'showcase/a.png']);
        $static = ShowcaseItem::create(['type' => 'project', 'title' => 'B', 'cover_image' => '/assets/img/x.png']);
        $none = ShowcaseItem::create(['type' => 'project', 'title' => 'C']);

        $this->assertStringEndsWith('/storage/showcase/a.png', $uploaded->cover_url);
        $this->assertStringEndsWith('/assets/img/x.png', $static->cover_url);
        $this->assertNull($none->cover_url);
    }

    public function test_tags_categories_and_article_links_work(): void
    {
        $category = Category::create(['name' => 'Tools', 'type' => 'showcase']);
        $sameInBlog = Category::create(['name' => 'Tools', 'type' => 'article']);
        $item = ShowcaseItem::create(['type' => 'project', 'title' => 'P', 'category_id' => $category->id]);
        $tag = Tag::create(['name' => 'Laravel']);
        $article = Article::create(['title' => 'About P']);

        $item->tags()->attach($tag);
        $article->tags()->attach($tag);
        $article->showcaseItems()->attach($item);

        $this->assertSame('tools', $category->slug);
        $this->assertSame('tools', $sameInBlog->slug); // same slug is allowed in another type
        $this->assertSame('laravel', $tag->slug);
        $this->assertSame(1, $tag->showcaseItems()->count());
        $this->assertSame(1, $tag->articles()->count());
        $this->assertSame('About P', $item->articles->first()->title);
    }

    public function test_doc_pages_can_be_nested(): void
    {
        $parent = DocPage::create(['title' => 'Getting started']);
        $child = DocPage::create(['title' => 'Install', 'parent_id' => $parent->id]);

        $this->assertSame($parent->id, $child->parent->id);
        $this->assertSame(1, $parent->children()->count());
    }

    public function test_content_changes_are_in_the_audit_log_and_long_text_is_shortened(): void
    {
        $article = Article::create(['title' => 'Long one', 'body' => str_repeat('x', 5000)]);

        $log = AuditLog::where('event', 'created')->where('auditable_type', Article::class)->firstOrFail();

        $this->assertSame($article->id, (int) $log->auditable_id);
        $this->assertLessThan(400, strlen($log->new_values['body']));
    }

    public function test_media_reads_size_and_type_from_the_file(): void
    {
        \Storage::fake('public');
        \Storage::disk('public')->put('media/pic.txt', 'hello');

        $media = Media::create(['path' => 'media/pic.txt', 'disk' => 'public']);

        $this->assertSame('pic.txt', $media->name);
        $this->assertSame(5, $media->size);
    }

    public function test_settings_have_a_fallback_and_follow_changes(): void
    {
        $this->assertSame('fallback', Setting::value('site_tagline', 'fallback'));

        $this->seed(SiteDefaultsSeeder::class);
        $this->assertSame('Innovate · Automate · Grow', Setting::value('site_tagline'));

        Setting::where('key', 'site_tagline')->firstOrFail()->update(['value' => 'New line']);
        $this->assertSame('New line', Setting::value('site_tagline'));
    }

    public function test_seeders_are_safe_to_run_twice_and_keep_edits(): void
    {
        $this->seed(SiteDefaultsSeeder::class);
        Setting::where('key', 'contact_email')->update(['value' => 'me@example.test']);

        $this->seed(SiteDefaultsSeeder::class);
        $this->seed(ContentSeeder::class);
        $this->seed(ContentSeeder::class);

        $this->assertSame('me@example.test', Setting::value('contact_email'));
        $this->assertSame(3, ShowcaseItem::count());
        $this->assertSame(7, \App\Modules\Content\Models\HomepageSection::count());
    }

    public function test_footer_shows_social_links_filled_in_settings(): void
    {
        $this->seed(SiteDefaultsSeeder::class);
        Setting::where('key', 'social_github')->update(['value' => 'https://github.com/scmsohel']);

        $this->get('/')->assertOk()->assertSee('https://github.com/scmsohel')->assertSee('Connect With Us');
    }
}
