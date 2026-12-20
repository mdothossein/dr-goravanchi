<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_second_visit_is_served_from_cache_with_the_same_csp_nonce(): void
    {
        Page::factory()->create(['slug' => 'rhinoplasty']);

        $first = $this->get('/rhinoplasty/')->assertOk()->assertHeader('X-Page-Cache', 'MISS');
        $second = $this->get('/rhinoplasty/')->assertOk()->assertHeader('X-Page-Cache', 'HIT');

        $this->assertSame($first->getContent(), $second->getContent());

        // the nonce in the cached HTML must match the CSP header sent with it
        preg_match("/'nonce-([^']+)'/", $second->headers->get('Content-Security-Policy'), $m);
        $this->assertNotEmpty($m[1] ?? null);
        $this->assertStringContainsString('nonce="'.$m[1].'"', $second->getContent());
        $this->assertSame('noindex, nofollow', $second->headers->get('X-Robots-Tag'));
    }

    public function test_saving_content_rebuilds_cached_pages(): void
    {
        $page = Page::factory()->create(['slug' => 'rhinoplasty', 'title' => 'عنوان قدیم']);

        $this->get('/rhinoplasty/')->assertHeader('X-Page-Cache', 'MISS');
        $this->get('/rhinoplasty/')->assertHeader('X-Page-Cache', 'HIT');

        $page->update(['title' => 'عنوان جدید']);

        $this->get('/rhinoplasty/')->assertHeader('X-Page-Cache', 'MISS')->assertSee('عنوان جدید');
    }

    public function test_unknown_query_strings_and_errors_are_not_cached(): void
    {
        Page::factory()->create(['slug' => 'rhinoplasty']);

        $response = $this->get('/rhinoplasty/?utm_source=ig')->assertOk();
        $this->assertFalse($response->headers->has('X-Page-Cache'));

        $this->get('/missing/')->assertNotFound();
        $this->get('/missing/')->assertNotFound()->assertHeaderMissing('X-Page-Cache');
    }

    public function test_public_pages_set_no_cookies(): void
    {
        Page::factory()->create(['slug' => 'rhinoplasty']);

        $response = $this->get('/rhinoplasty/');

        $this->assertSame([], $response->headers->getCookies());
    }
}
