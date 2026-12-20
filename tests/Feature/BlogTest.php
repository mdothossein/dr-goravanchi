<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_page_has_article_schema_and_links_back_to_its_service(): void
    {
        $service = Page::factory()->create(['slug' => 'male-breast-reduction-gynecomastia', 'title' => 'ژینکوماستی']);
        $article = Article::factory()->create(['slug' => 'gynecomastia-exercise', 'page_id' => $service->id]);

        $this->get('/blog/gynecomastia-exercise/')->assertOk()
            ->assertSee('<link rel="canonical" href="https://dr-goravanchi.test/blog/gynecomastia-exercise/">', false)
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee($service->url(), false);

        $this->assertSame('https://dr-goravanchi.test/blog/gynecomastia-exercise/', $article->url());
    }

    public function test_draft_articles_waiting_for_the_doctor_are_hidden_everywhere(): void
    {
        Article::factory()->draft()->create(['slug' => 'arm-lift-or-liposuction', 'title' => 'لیفت بازو یا لیپوساکشن؟']);

        $this->get('/blog/arm-lift-or-liposuction/')->assertNotFound();
        $this->get('/blog/')->assertOk()->assertDontSee('لیفت بازو یا لیپوساکشن؟');
        $this->get('/sitemap-blog-fa.xml')->assertOk()->assertDontSee('arm-lift-or-liposuction');
    }

    public function test_blog_index_in_both_languages(): void
    {
        Article::factory()->create(['title' => 'مقالهٔ فارسی']);
        Article::factory()->create(['locale' => 'en', 'title' => 'English article']);

        $this->get('/blog/')->assertOk()->assertSee('مقالهٔ فارسی')->assertDontSee('English article')
            ->assertSee('<link rel="canonical" href="https://dr-goravanchi.test/blog/">', false);
        $this->get('/en/blog/')->assertOk()->assertSee('English article')->assertDontSee('مقالهٔ فارسی');
    }
}
