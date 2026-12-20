<?php

namespace App\Models;

use App\Models\Concerns\LocalizedContent;
use App\Support\Url;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Blog article at /blog/{slug}/ or /en/blog/{slug}/. Medical articles stay
 * drafts until the doctor approves them.
 *
 * @property int $id
 * @property string $title
 * @property ?string $meta_title
 * @property ?string $image_url
 * @property ?int $page_id
 */
class Article extends Model
{
    use HasFactory, LocalizedContent;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function url(): string
    {
        return Url::to('blog/'.$this->slug, $this->locale);
    }
}
