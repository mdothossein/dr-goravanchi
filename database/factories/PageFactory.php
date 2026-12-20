<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Page> */
class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            'locale' => 'fa',
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'template' => 'procedure',
            'title' => 'رینوپلاستی (جراحی زیبایی بینی)',
            'meta_description' => 'رینوپلاستی برای اصلاح فرم بینی و مشکلات تنفسی.',
            'body' => '<h2>چه کسانی کاندید هستند؟</h2><p>متن نمونه.</p>',
            'status' => Page::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ];
    }

    public function en(): static
    {
        return $this->state(['locale' => 'en', 'title' => 'Rhinoplasty', 'meta_description' => 'Rhinoplasty in Tehran.']);
    }

    public function draft(): static
    {
        return $this->state(['status' => Page::STATUS_DRAFT, 'published_at' => null]);
    }

    public function home(): static
    {
        return $this->state(['template' => 'home', 'slug' => 'home']);
    }
}
