<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Uploaded image. Files live in the public web folder under uploads/
 * (the host has no storage:link), so the URL is asset('uploads/...').
 *
 * @property int $id
 * @property string $path relative to public/, e.g. "uploads/2026/12/abc.webp"
 * @property ?array $variants ['thumb' => path, 'medium' => path]
 */
class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['user_id', 'path', 'original_name', 'mime', 'size', 'width', 'height', 'alt', 'variants'];

    protected function casts(): array
    {
        return ['variants' => 'array'];
    }

    public function url(?string $variant = null): string
    {
        $path = $variant && isset($this->variants[$variant]) ? $this->variants[$variant] : $this->path;

        return asset($path);
    }
}
