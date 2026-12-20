<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Every URL must be identical to the WordPress site, trailing slash included.
 * A failure here means indexed URLs would change on migration day.
 */
class UrlStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_urls_without_trailing_slash_redirect_permanently_to_the_slashed_url(): void
    {
        $this->get('/rhinoplasty')->assertStatus(301)->assertRedirect('https://dr-goravanchi.test/rhinoplasty/');
        $this->get('/en')->assertStatus(301)->assertRedirect('https://dr-goravanchi.test/en/');
        $this->get('/blog/gynecomastia-exercise?utm_source=x')
            ->assertStatus(301)
            ->assertRedirect('https://dr-goravanchi.test/blog/gynecomastia-exercise/?utm_source=x');
    }

    public function test_files_are_not_given_a_trailing_slash(): void
    {
        $this->get('/robots.txt')->assertOk();
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_model_urls_match_the_wordpress_shapes(): void
    {
        $fa = Page::factory()->create(['slug' => 'rhinoplasty']);
        $en = Page::factory()->en()->create(['slug' => 'rhinoplasty']);
        $home = Page::factory()->home()->en()->create();
        $article = Article::factory()->create(['slug' => 'gynecomastia-exercise']);
        $enArticle = Article::factory()->create(['locale' => 'en', 'slug' => 'gynecomastia-exercise']);

        $this->assertSame('https://dr-goravanchi.test/rhinoplasty/', $fa->url());
        $this->assertSame('https://dr-goravanchi.test/en/rhinoplasty/', $en->url());
        $this->assertSame('https://dr-goravanchi.test/en/', $home->url());
        $this->assertSame('https://dr-goravanchi.test/blog/gynecomastia-exercise/', $article->url());
        $this->assertSame('https://dr-goravanchi.test/en/blog/gynecomastia-exercise/', $enArticle->url());
    }

    public function test_persian_slugs_are_encoded_in_lowercase_like_wordpress(): void
    {
        $page = Page::factory()->create(['slug' => 'درباره-دکتر-فرهود-گوراوانچی', 'template' => 'about']);

        $this->assertSame(
            'https://dr-goravanchi.test/%d8%af%d8%b1%d8%a8%d8%a7%d8%b1%d9%87-%d8%af%da%a9%d8%aa%d8%b1-%d9%81%d8%b1%d9%87%d9%88%d8%af-%da%af%d9%88%d8%b1%d8%a7%d9%88%d8%a7%d9%86%da%86%db%8c/',
            $page->url(),
        );

        $this->get('/%D8%AF%D8%B1%D8%A8%D8%A7%D8%B1%D9%87-%D8%AF%DA%A9%D8%AA%D8%B1-%D9%81%D8%B1%D9%87%D9%88%D8%AF-%DA%AF%D9%88%D8%B1%D8%A7%D9%88%D8%A7%D9%86%DA%86%DB%8C/')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.$page->url().'">', false);
    }

    public function test_a_slug_pasted_already_encoded_is_stored_decoded(): void
    {
        $page = Page::factory()->create(['slug' => '/%D8%A8%DB%8C%D9%86%DB%8C/']);

        $this->assertSame('بینی', $page->fresh()->slug);
    }

    public function test_the_odd_english_tattoo_slug_is_kept_exactly(): void
    {
        // live URL on WordPress (a Persian letter slipped into it); kept until we decide on a 301
        $page = Page::factory()->en()->create(['slug' => 'tatشtattoo-removal-with-medlite-laser']);

        $this->get('/en/tat%D8%B4tattoo-removal-with-medlite-laser/')->assertOk();
        $this->assertSame('https://dr-goravanchi.test/en/tat%d8%b4tattoo-removal-with-medlite-laser/', $page->url());
    }

    public function test_no_static_robots_txt_overrides_the_dynamic_one(): void
    {
        // the web server would serve the file before Laravel: staging would say "allowed"
        $this->assertFileDoesNotExist(public_path('robots.txt'));
    }

    public function test_htaccess_never_strips_trailing_slashes(): void
    {
        $htaccess = file_get_contents(public_path('.htaccess'));

        $this->assertStringNotContainsString('RewriteCond %{REQUEST_URI} (.+)/$', $htaccess);
    }
}
