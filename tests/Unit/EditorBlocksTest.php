<?php

namespace Tests\Unit;

use App\Modules\Content\Blocks\ButtonBlock;
use App\Modules\Content\Blocks\CalloutBlock;
use App\Modules\Content\Blocks\VideoBlock;
use PHPUnit\Framework\TestCase;

class EditorBlocksTest extends TestCase
{
    public function test_callout_escapes_text_and_falls_back_to_info(): void
    {
        $html = CalloutBlock::toHtml(['tone' => 'bad', 'title' => '<b>Hi</b>', 'text' => '<script>x</script>'], []);

        $this->assertStringContainsString('data-tone="info"', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('<b>Hi</b>', $html);
    }

    public function test_button_only_allows_safe_links(): void
    {
        $this->assertSame('https://example.com/a', ButtonBlock::safeUrl('https://example.com/a'));
        $this->assertSame('/blog', ButtonBlock::safeUrl('/blog'));
        $this->assertSame('#', ButtonBlock::safeUrl('javascript:alert(1)'));
        $this->assertSame('#', ButtonBlock::safeUrl('//evil.com'));
        $this->assertStringContainsString('href="#"', ButtonBlock::toHtml(['label' => 'Go', 'url' => 'javascript:alert(1)'], []));
    }

    public function test_video_accepts_only_youtube_links(): void
    {
        $this->assertSame('dQw4w9WgXcQ', VideoBlock::youtubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', VideoBlock::youtubeId('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertNull(VideoBlock::youtubeId('https://evil.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('', VideoBlock::toHtml(['url' => 'https://evil.com'], []));
        $this->assertStringContainsString('youtube-nocookie.com/embed/dQw4w9WgXcQ', VideoBlock::toHtml(['url' => 'https://youtu.be/dQw4w9WgXcQ'], []));
    }
}
