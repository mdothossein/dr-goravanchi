<?php

namespace Tests\Feature;

use App\Models\Redirect;
use App\Services\Seo\RedirectService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_stored_redirect_answers_301_to_the_slashed_target(): void
    {
        // same redirect the WordPress plugin does today
        app(RedirectService::class)->record('/breast-lift-mastopexy/', '/breast-lift/');

        $this->get('/breast-lift-mastopexy/')->assertStatus(301)->assertRedirect('https://dr-goravanchi.test/breast-lift/');
        $this->get('/breast-lift-mastopexy/?utm_source=ig')->assertRedirect('https://dr-goravanchi.test/breast-lift/?utm_source=ig');
        $this->assertSame(2, Redirect::query()->value('hits'));
    }

    public function test_gone_paths_answer_410(): void
    {
        app(RedirectService::class)->gone('/detail/some-spam/', 'spam pages');

        $this->get('/detail/some-spam/')->assertStatus(410)->assertHeader('X-Robots-Tag', 'noindex');
    }

    public function test_redirect_chains_are_collapsed_and_loops_removed(): void
    {
        $service = app(RedirectService::class);
        $service->record('/a/', '/b/');
        $service->record('/b/', '/c/');

        $this->assertSame('/c/', Redirect::query()->where('from_path', '/a')->value('to_path'));
        $this->assertSame('/c/', Redirect::query()->where('from_path', '/b')->value('to_path'));

        $service->record('/c/', '/a/');

        $this->assertNull(Redirect::query()->where('from_path', '/a')->first());
    }

    public function test_persian_redirect_targets_are_encoded(): void
    {
        app(RedirectService::class)->record('/old-about/', '/درباره-دکتر/');

        $this->get('/old-about/')->assertRedirect('https://dr-goravanchi.test/%d8%af%d8%b1%d8%a8%d8%a7%d8%b1%d9%87-%d8%af%da%a9%d8%aa%d8%b1/');
    }

    public function test_unknown_pages_are_plain_404s(): void
    {
        $this->get('/no-such-page/')->assertNotFound()->assertSee('noindex', false);
    }
}
