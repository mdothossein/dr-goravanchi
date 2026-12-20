<?php

namespace App\Models;

use App\Support\ContentVersion;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $from_path decoded path without trailing slash: "/breast-lift-mastopexy"
 * @property ?string $to_path path with trailing slash, or null for 410
 * @property int $status 301 or 410
 * @property int $hits
 */
class Redirect extends Model
{
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => ContentVersion::bump());
        static::deleted(fn () => ContentVersion::bump());
    }
}
