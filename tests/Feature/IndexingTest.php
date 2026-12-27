<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The staging subdomain must never be indexed; production must be.
 */
class IndexingTest extends TestCase
{
    use RefreshDatabase;

    public function test_staging_is_noindex_everywhere(): void
    {
        config(['site.indexable' => false]);
        Page::factory()->create(['slug' => 'rhinoplasty']);

        $this->get('/rhinoplasty/')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->get('/robots.txt')->assertOk()->assertSee("User-agent: *\nDisallow: /", false)->assertDontSee('Sitemap:');
    }

    public function test_production_is_indexable_and_lists_the_sitemap(): void
    {
        config(['site.indexable' => true]);
        Page::factory()->create(['slug' => 'rhinoplasty']);

        $response = $this->get('/rhinoplasty/')->assertOk()
            ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large">', false);
        $this->assertFalse($response->headers->has('X-Robots-Tag'));

        $this->get('/robots.txt')->assertSee('Sitemap: https://dr-goravanchi.test/sitemap.xml', false)
            ->assertSee('Disallow: /admin/', false);
    }

    public function test_sitemaps_list_published_pages_with_trailing_slashes(): void
    {
        Page::factory()->create(['slug' => 'rhinoplasty']);
        Page::factory()->en()->create(['slug' => 'rhinoplasty']);
        Page::factory()->draft()->create(['slug' => 'hidden']);

        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('https://dr-goravanchi.test/sitemap-pages-fa.xml')
            ->assertSee('https://dr-goravanchi.test/sitemap-blog-en.xml');

        $this->get('/sitemap-pages-fa.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://dr-goravanchi.test/rhinoplasty/</loc>', false)
            ->assertDontSee('/en/rhinoplasty/')
            ->assertDontSee('hidden');

        $this->get('/sitemap-pages-en.xml')->assertSee('<loc>https://dr-goravanchi.test/en/rhinoplasty/</loc>', false);
        $this->get('/sitemap-nope.xml')->assertNotFound();
    }

    public function test_staging_password_locks_every_page(): void
    {
        config(['site.staging_auth.user' => 'clinic', 'site.staging_auth.password' => 'secret']);

        $this->get('/')->assertStatus(401)->assertHeader('WWW-Authenticate');
        $this->get('/robots.txt')->assertStatus(401);
        $this->get('/', ['PHP_AUTH_USER' => 'clinic', 'PHP_AUTH_PW' => 'wrong'])->assertStatus(401);
        $this->get('/', ['PHP_AUTH_USER' => 'clinic', 'PHP_AUTH_PW' => 'secret'])->assertOk();
    }

    public function test_staging_sign_in_form_sets_a_cookie_that_unlocks_the_site(): void
    {
        config(['site.staging_auth.user' => 'clinic', 'site.staging_auth.password' => 'secret']);

        $this->get('/en/')->assertStatus(401)
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertSee('<form method="post" action="/_staging/">', false)
            ->assertSee('name="next" value="/en/"', false);

        $this->post('/_staging/', ['user' => 'clinic', 'password' => 'wrong', 'next' => '/en/'])
            ->assertStatus(401)->assertSee('Wrong username or password.');

        $response = $this->post('/_staging/', ['user' => 'clinic', 'password' => 'secret', 'next' => '/en/'])
            ->assertStatus(303)->assertRedirect('https://dr-goravanchi.test/en/');

        $cookie = collect($response->headers->getCookies())->firstWhere(fn ($c) => $c->getName() === 'staging_ok');
        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isHttpOnly());

        $this->withUnencryptedCookie('staging_ok', $cookie->getValue())->get('/en/')->assertOk();
        $this->withUnencryptedCookie('staging_ok', 'forged')->get('/en/')->assertStatus(401);

        // the admin panel runs in the "web" group, which decrypts cookies
        $this->withUnencryptedCookie('staging_ok', $cookie->getValue())->get('/admin/setup')->assertOk();
        $this->withUnencryptedCookie('staging_ok', 'forged')->get('/admin/setup')->assertStatus(401);
    }

    public function test_sign_in_tolerates_phone_keyboards(): void
    {
        config(['site.staging_auth.user' => 'clinic', 'site.staging_auth.password' => 'secret']);

        $this->post('/_staging/', ['user' => 'Clinic ', 'password' => 'secret ', 'next' => '/en/'])->assertStatus(303);
        $this->post('/_staging/', ['user' => 'clinic', 'password' => 'Secret', 'next' => '/en/'])->assertStatus(401);
    }

    public function test_sign_in_never_redirects_to_another_site(): void
    {
        config(['site.staging_auth.user' => 'clinic', 'site.staging_auth.password' => 'secret']);

        $this->post('/_staging/', ['user' => 'clinic', 'password' => 'secret', 'next' => '//evil.example/'])
            ->assertRedirect('https://dr-goravanchi.test/');
    }
}
