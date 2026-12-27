<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Services\WordPressImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class WordPressImportTest extends TestCase
{
    use RefreshDatabase;

    private function wp(int $id, string $path, string $title, string $content, array $translations = []): array
    {
        return [
            'id' => $id, 'link' => "https://dr-goravanchi.com$path", 'lang' => 'en', 'translations' => $translations,
            'title' => ['rendered' => $title], 'content' => ['rendered' => $content],
            'excerpt' => ['rendered' => "<p>About $title.</p>\n"],
            'date_gmt' => '2026-09-01T08:00:00', 'modified_gmt' => '2026-09-05T08:00:00',
        ];
    }

    private function import(array $pages): void
    {
        $this->partialMock(WordPressImporter::class, fn (MockInterface $mock) => $mock
            ->shouldAllowMockingProtectedMethods()->shouldReceive('request')->once()->andReturn([$pages, 1]));
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post('/admin/system', ['command' => 'import-en'])->assertRedirect()->assertSessionHasNoErrors();
    }

    public function test_pages_keep_their_address_seo_and_text(): void
    {
        $this->import([
            $this->wp(401, '/en/', 'Home', '<p>Home</p>'),
            $this->wp(515, '/en/cleft-lip-palate/', 'Cleft lip &amp; palate', '<style>.x{}</style><div class="e"><h2 class="wp-block-heading"><strong>What’s it?</strong></h2>'
                .'<p>&nbsp;</p><p class="wp-block-paragraph">Text</p><figure class="wp-block-image"><img src="https://dr-goravanchi.com/wp-content/uploads/a.jpg" srcset="b.jpg 1w" width="10" height="20" alt="A"></figure>'
                .'<a href="http://drgoravanchi.com/contact-us/">contact</a> <a href="https://dr-goravanchi.com/en/faq/">faq</a></div><script>x()</script>', ['en' => 515, 'fa' => 205]),
            $this->wp(478, '/en/tat%d8%b4tattoo/', 'Tattoo Removal', '<p>Laser</p>'),
        ]);

        $this->assertSame(2, Page::query()->count());
        $page = Page::query()->where('slug', 'cleft-lip-palate')->first();
        $this->assertSame('Cleft lip & palate', $page->title);
        $this->assertSame('wp-205', $page->translation_group);
        $this->assertSame('2026-09-05', $page->updated_at->toDateString());
        $this->assertStringContainsString('<h2>What’s it?</h2>', $page->body);
        $this->assertStringContainsString('src="https://dr-goravanchi.com/wp-content/uploads/a.jpg"', $page->body);
        $this->assertStringContainsString('href="#book"', $page->body);
        $this->assertStringContainsString('href="/en/faq/"', $page->body);
        foreach (['srcset', 'wp-block', '<script', '<style', '<div', '<strong'] as $junk) {
            $this->assertStringNotContainsString($junk, $page->body);
        }

        $this->get('/en/cleft-lip-palate/')->assertOk()
            ->assertSee('<meta name="description" content="About Cleft lip', false);
        $this->get('/en/tat%d8%b4tattoo/')->assertOk();
    }

    public function test_running_it_again_does_not_overwrite_edits(): void
    {
        $pages = [$this->wp(499, '/en/rhinoplasty/', 'Rhinoplasty', '<p>Old</p>')];
        $this->import($pages);
        Page::query()->first()->update(['body' => '<p>Edited</p>']);
        $this->import($pages);

        $this->assertSame(1, Page::query()->count());
        $this->assertStringContainsString('Edited', Page::query()->first()->body);
    }

    public function test_the_faq_page_keeps_its_questions_as_structured_data(): void
    {
        $this->import([$this->wp(1016, '/en/faq/', 'Frequently Asked Questions', '<h1>FAQ</h1><details class="cr"><summary>Cost?<span aria-hidden="true"></span></summary><div><p>It depends.</p></div></details>')]);

        $this->assertEquals([['q' => 'Cost?', 'a' => 'It depends.']], Page::query()->first()->data['faq']);
        $html = $this->get('/en/faq/')->assertOk()->assertSee('FAQPage', false)->assertSee('<summary>Cost?</summary>', false)->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
    }
}
