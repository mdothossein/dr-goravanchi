<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Article> */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        return [
            'locale' => 'fa',
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'title' => 'ژینکوماستی با ورزش بهتر می‌شود؟',
            'meta_description' => 'ورزش فقط چربی سینه را کم می‌کند، نه بافت غده را.',
            'body' => '<p>متن مقاله.</p>',
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => Article::STATUS_DRAFT, 'published_at' => null]);
    }
}
