<?php

namespace App\Models;

use App\Models\Concerns\LocalizedContent;
use App\Support\Url;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A page at /{slug}/ (Persian) or /en/{slug}/ (English). The home page is
 * the page whose template is "home"; its slug is ignored for its URL.
 *
 * @property int $id
 * @property string $template
 * @property string $title
 * @property ?string $h1
 * @property ?string $meta_title
 * @property ?array $data
 * @property ?string $image_url
 */
class Page extends Model
{
    use HasFactory, LocalizedContent;

    public const TEMPLATES = ['home', 'page', 'procedure', 'about', 'faq', 'contact'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function isHome(): bool
    {
        return $this->template === 'home';
    }

    public function url(): string
    {
        return Url::to($this->isHome() ? '' : $this->slug, $this->locale);
    }

    public function heading(): string
    {
        return $this->h1 ?: $this->title;
    }
}
