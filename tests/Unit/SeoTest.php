<?php

namespace Tests\Unit;

use App\Support\Seo\Seo;
use App\Support\Url;
use Tests\TestCase;

class SeoTest extends TestCase
{
    public function test_clean_text_strips_html_and_cuts_at_a_word(): void
    {
        $text = Seo::cleanText('<p>'.str_repeat('کلمه ', 60).'</p>');

        $this->assertLessThanOrEqual(160, mb_strlen($text));
        $this->assertStringEndsWith('…', $text);
        $this->assertStringNotContainsString('<p>', $text);
    }

    public function test_single_language_pages_print_no_hreflang(): void
    {
        $seo = (new Seo)->alternates(['fa' => 'https://x.test/a/']);

        $this->assertSame([], $seo->getAlternates());
    }

    public function test_url_builder_adds_prefix_and_trailing_slash(): void
    {
        config(['app.url' => 'https://dr-goravanchi.com']);

        $this->assertSame('https://dr-goravanchi.com/', Url::to('', 'fa'));
        $this->assertSame('https://dr-goravanchi.com/en/', Url::to('/', 'en'));
        $this->assertSame('https://dr-goravanchi.com/en/blog/a-b/', Url::to('/blog/a-b/', 'en'));
        $this->assertSame('https://dr-goravanchi.com/%d8%a8%db%8c%d9%86%db%8c/', Url::to('بینی', 'fa'));
    }
}
