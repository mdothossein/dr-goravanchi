<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_published_page_has_wordpress_style_title_canonical_and_one_h1(): void
    {
        $page = Page::factory()->create(['slug' => 'rhinoplasty']);

        $html = $this->get('/rhinoplasty/')->assertOk()->getContent();

        $this->assertStringContainsString('<title>رینوپلاستی (جراحی زیبایی بینی) – دکتر فرهود گوراوانچی</title>', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://dr-goravanchi.test/rhinoplasty/">', $html);
        $this->assertStringContainsString('<meta name="description" content="'.$page->meta_description.'">', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('<html lang="fa" dir="rtl">', $html);
    }

    public function test_translations_get_hreflang_links_and_x_default(): void
    {
        Page::factory()->create(['slug' => 'rhinoplasty', 'translation_group' => 'rhino']);
        Page::factory()->en()->create(['slug' => 'rhinoplasty', 'translation_group' => 'rhino']);

        foreach (['/rhinoplasty/', '/en/rhinoplasty/'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('<link rel="alternate" hreflang="fa" href="https://dr-goravanchi.test/rhinoplasty/">', false)
                ->assertSee('<link rel="alternate" hreflang="en" href="https://dr-goravanchi.test/en/rhinoplasty/">', false)
                ->assertSee('<link rel="alternate" hreflang="x-default" href="https://dr-goravanchi.test/rhinoplasty/">', false);
        }
    }

    public function test_a_draft_translation_is_not_linked(): void
    {
        Page::factory()->create(['slug' => 'rhinoplasty', 'translation_group' => 'rhino']);
        Page::factory()->en()->draft()->create(['slug' => 'rhinoplasty', 'translation_group' => 'rhino']);

        $this->get('/rhinoplasty/')->assertOk()->assertDontSee('<link rel="alternate" hreflang="en"', false);
    }

    public function test_drafts_and_other_languages_are_not_found(): void
    {
        Page::factory()->draft()->create(['slug' => 'draft-page']);
        Page::factory()->en()->create(['slug' => 'english-only']);

        $this->get('/draft-page/')->assertNotFound();
        $this->get('/english-only/')->assertNotFound();
        $this->get('/en/english-only/')->assertOk()->assertSee('<html lang="en" dir="ltr">', false);
    }

    public function test_home_pages_carry_the_same_clinic_schema_as_wordpress(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<link rel="canonical" href="https://dr-goravanchi.test/">', false)
            ->assertSee('"@id":"https://dr-goravanchi.test/#clinic"', false)
            ->assertSee('"@id":"https://dr-goravanchi.test/#doctor"', false)
            ->assertSee('"medicalSpecialty":"https://schema.org/PlasticSurgery"', false)
            ->assertSee('<title>دکتر فرهود گوراوانچی – فوق تخصص جراحی پلاستیک، زیبایی و ترمیمی</title>', false);

        $this->get('/en/')->assertOk()
            ->assertSee('"name":"Dr. Farhood Goravanchi"', false)
            ->assertSee('"url":"https://dr-goravanchi.test/en/"', false)
            ->assertDontSee('Farhoud');
    }

    public function test_english_home_has_the_full_design_and_links_to_real_procedure_pages(): void
    {
        $html = $this->get('/en/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('<h1 class="hero__eyebrow">Dr. Farhood Goravanchi · Plastic, Aesthetic &amp; Reconstructive Surgeon in Tehran</h1>', $html);

        foreach (['class="doctor"', 'id="procedures"', 'id="book"', 'class="diamond"', 'Recognized &amp; Renowned', 'class="skyline', '<video class="hero__media"'] as $part) {
            $this->assertStringContainsString($part, $html);
        }

        // English slugs differ from Persian ones in places; links must use the English page
        $this->assertStringContainsString('href="https://dr-goravanchi.test/en/breast-lift-mastopexy/"', $html);
        $this->assertStringContainsString('href="https://dr-goravanchi.test/en/rhinoplasty/"', $html);
        $this->assertStringNotContainsString('href="https://dr-goravanchi.test/en/breast-lift/"', $html);
    }

    public function test_persian_home_links_to_persian_slugs(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('href="https://dr-goravanchi.test/breast-lift/"', false)
            ->assertSee('href="https://dr-goravanchi.test/but-aug/"', false)
            ->assertDontSee('/en/rhinoplasty/"', false);
    }

    public function test_body_html_is_sanitized_on_save(): void
    {
        $page = Page::factory()->create(['body' => '<p onclick="x()">ok</p><script>alert(1)</script>']);

        $this->assertStringNotContainsString('<script', $page->body);
        $this->assertStringNotContainsString('onclick', $page->body);
        $this->assertStringContainsString('ok', $page->body);
    }

    public function test_faq_pages_output_faq_schema(): void
    {
        Page::factory()->create([
            'slug' => 'faq',
            'template' => 'faq',
            'data' => ['faq' => [['q' => 'دوران نقاهت چقدر است؟', 'a' => 'معمولاً یک تا دو هفته.']]],
        ]);

        $this->get('/faq/')->assertOk()->assertSee('"@type":"FAQPage"', false);
    }
}
