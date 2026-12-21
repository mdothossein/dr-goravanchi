<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Section;
use App\Models\User;
use App\Support\Builder\SectionDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_first_visit_creates_the_admin_and_then_setup_closes(): void
    {
        $this->get('/admin/login')->assertRedirect(route('admin.setup'));
        $this->get('/admin/setup')->assertOk()->assertSee('ساخت حساب و ورود');

        $this->post('/admin/setup', [
            'name' => 'Clinic', 'email' => 'admin@example.com',
            'password' => 'a-long-password', 'password_confirmation' => 'a-long-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertTrue(User::query()->where('email', 'admin@example.com')->value('is_admin'));
        $this->get('/admin/setup')->assertNotFound();
    }

    public function test_admin_pages_need_an_admin_and_are_noindex(): void
    {
        $this->admin();
        $this->get('/admin')->assertRedirect();
        $this->actingAs(User::factory()->create(['is_admin' => false]))->get('/admin')->assertForbidden();

        $this->actingAs($this->admin())->get('/admin')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_home_shows_the_default_layout_until_it_is_built(): void
    {
        $this->get('/en/')->assertOk()->assertSee('class="doctor"', false)->assertSee('Goravanchi');
        $this->assertSame(0, Section::query()->count());

        $this->actingAs($this->admin())->post('/admin/sections/seed', ['area' => 'home:en'])->assertRedirect();
        $this->assertSame(count(SectionDefaults::rows('home:en')), Section::query()->where('area', 'home:en')->count());
    }

    public function test_site_works_before_the_builder_tables_exist(): void
    {
        Schema::drop('sections');

        $this->get('/en/')->assertOk()->assertSee('class="doctor"', false);
        Page::factory()->en()->create(['slug' => 'rhinoplasty']);
        $this->get('/en/rhinoplasty/')->assertOk();
    }

    public function test_editing_a_section_changes_the_site_and_rebuilds_the_cache(): void
    {
        $this->actingAs($this->admin())->post('/admin/sections/seed', ['area' => 'home:en']);
        $hero = Section::query()->where('area', 'home:en')->where('type', 'hero')->first();

        $this->get('/en/')->assertSee('Goravanchi');

        $this->put('/admin/sections/'.$hero->id, [
            'is_active' => 1,
            'data' => [...$hero->data, 'name' => 'Dr G', 'video' => 'javascript:alert(1)', 'image' => '/uploads/a.jpg'],
        ])->assertRedirect();

        $hero->refresh();
        $this->assertSame('Dr G', $hero->data['name']);
        $this->assertSame('', $hero->data['video']);
        $this->get('/en/')->assertSee('Dr G')->assertDontSee('javascript:', false);
    }

    public function test_hidden_and_reordered_sections(): void
    {
        $this->actingAs($this->admin())->post('/admin/sections/seed', ['area' => 'home:en']);
        $doctor = Section::query()->where('type', 'doctor')->first();

        $this->post('/admin/sections/'.$doctor->id.'/toggle');
        $this->get('/en/')->assertDontSee('class="doctor"', false);

        $this->post('/admin/sections/'.$doctor->id.'/toggle');
        $this->post('/admin/sections/'.$doctor->id.'/move', ['dir' => 'up']);
        $this->assertSame(0, $doctor->fresh()->sort);
    }

    public function test_placeholder_images_are_flagged(): void
    {
        $this->assertTrue(Section::isPlaceholder('https://www.ghavamiplasticsurgery.com/x.webp'));
        $this->assertFalse(Section::isPlaceholder('https://dr-goravanchi.com/wp-content/uploads/x.jpg'));

        $this->actingAs($this->admin())->post('/admin/sections/seed', ['area' => 'home:en']);
        $this->get('/admin/sections?area=home:en')->assertOk()->assertSee('موقت');
    }

    public function test_pages_can_be_built_with_sections(): void
    {
        $page = Page::factory()->en()->create(['slug' => 'rhinoplasty', 'body' => '<p>old body</p>']);
        $this->get('/en/rhinoplasty/')->assertSee('old body')->assertSee('class="pbanner"', false)->assertSee('class="side-box"', false);

        $this->actingAs($this->admin())->post('/admin/sections', [
            'area' => 'page:'.$page->id, 'type' => 'faq', 'is_active' => 1,
            'data' => ['title' => 'FAQ', 'items' => [['question' => 'How long is recovery?', 'answer' => 'Two weeks.']]],
        ])->assertRedirect();

        $this->get('/en/rhinoplasty/')->assertDontSee('old body')->assertSee('How long is recovery?')->assertSee('"@type":"FAQPage"', false);
    }

    public function test_changing_a_published_slug_in_admin_adds_a_301(): void
    {
        $page = Page::factory()->en()->create(['slug' => 'old-name']);

        $this->actingAs($this->admin())->put('/admin/pages/'.$page->id, [
            'locale' => 'en', 'title' => $page->title, 'slug' => 'new-name', 'template' => 'procedure', 'status' => 'published',
        ])->assertRedirect();

        $this->get('/en/old-name/')->assertRedirect('https://dr-goravanchi.test/en/new-name/');
    }
}
