<?php

namespace App\Models\Concerns;

use App\Support\Content\HtmlSanitizer;
use App\Support\ContentVersion;
use App\Support\Seo\Seo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

/**
 * Shared by Page and Article: language, publish state, translations,
 * sanitized body, meta description, and page-cache invalidation.
 *
 * @property string $locale
 * @property string $slug
 * @property string $status
 * @property ?string $translation_group
 * @property ?string $body
 * @property ?string $excerpt
 * @property ?string $meta_description
 * @property ?Carbon $published_at
 */
trait LocalizedContent
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public static function bootLocalizedContent(): void
    {
        static::saving(function (self $model) {
            // trailing/leading slashes would create a second URL for the same page
            $model->slug = trim(rawurldecode((string) $model->slug), '/ ');

            if ($model->isDirty('body')) {
                $model->body = HtmlSanitizer::clean($model->body);
            }

            if ($model->status === self::STATUS_PUBLISHED && $model->published_at === null) {
                $model->published_at = now();
            }
        });

        static::saved(fn () => ContentVersion::bump());
        static::deleted(fn () => ContentVersion::bump());
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeLocale(Builder $query, string $locale): Builder
    {
        return $query->where('locale', $locale);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && ($this->published_at === null || $this->published_at->isPast());
    }

    /** Published versions of this content in every language, this one included, keyed by locale. */
    public function translations(): Collection
    {
        if ($this->translation_group === null) {
            return (new Collection([$this]))->keyBy('locale');
        }

        return static::query()->published()
            ->where('translation_group', $this->translation_group)
            ->get()
            ->keyBy('locale');
    }

    /** @return array<string, string> locale => URL, for seo()->alternates() */
    public function alternateUrls(): array
    {
        return $this->translations()->map(fn (self $t) => $t->url())->all();
    }

    public function metaDescription(): ?string
    {
        $text = $this->meta_description ?: $this->excerpt ?: strip_tags((string) $this->body);

        return $text === '' ? null : Seo::cleanText($text);
    }

    abstract public function url(): string;
}
