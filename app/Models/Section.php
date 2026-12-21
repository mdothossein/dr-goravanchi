<?php

namespace App\Models;

use App\Support\Builder\SectionDefaults;
use App\Support\ContentVersion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

/**
 * Page builder section (pattern from Charminja).
 *
 * Each type: a label + the fields of its admin form. Rendering:
 * resources/views/sections/{type}.blade.php. The admin form is generated
 * from the fields. New section = one entry here + one Blade file.
 *
 * Field types: text, textarea, html, media (URL), video (URL), url, bool,
 * number, select, repeater.
 *
 * Areas: home:en, home:fa, page:{id} (a page built entirely with sections),
 * banner:{locale} (inner-page banner), after:{locale} (after inner-page
 * content), footer (footer logos, both languages).
 *
 * @property int $id
 * @property string $area
 * @property string $type
 * @property ?string $title
 * @property ?array $data
 * @property int $sort
 * @property bool $is_active
 */
class Section extends Model
{
    /** images and videos from this host are temporary stand-ins and get a "temporary" badge in the admin */
    public const PLACEHOLDER_HOSTS = ['www.ghavamiplasticsurgery.com', 'ghavamiplasticsurgery.com'];

    public const AREAS = [
        'home:en' => 'صفحهٔ اصلی انگلیسی',
        'home:fa' => 'صفحهٔ اصلی فارسی',
        'banner:en' => 'بنر صفحه‌های داخلی (انگلیسی)',
        'banner:fa' => 'بنر صفحه‌های داخلی (فارسی)',
        'after:en' => 'بعد از محتوای صفحه‌های داخلی (انگلیسی)',
        'after:fa' => 'بعد از محتوای صفحه‌های داخلی (فارسی)',
        'footer' => 'لوگوهای فوتر (هر دو زبان)',
    ];

    public const SCHEMA = [
        'hero' => ['label' => 'هیرو با ویدیو', 'fields' => [
            'eyebrow' => ['type' => 'text', 'label' => 'خط بالای نام (H1 صفحه)'],
            'name' => ['type' => 'text', 'label' => 'نام درشت', 'default' => 'Goravanchi'],
            'script' => ['type' => 'text', 'label' => 'متن دست‌نویس مسی', 'default' => 'Plastic Surgery'],
            'video' => ['type' => 'video', 'label' => 'ویدیو (mp4)'],
            'poster' => ['type' => 'media', 'label' => 'عکس روی ویدیو قبل از پخش'],
            'image' => ['type' => 'media', 'label' => 'عکس (اگر ویدیو نباشد)'],
            'overlay' => ['type' => 'number', 'label' => 'تیرگی روی ویدیو (درصد)', 'default' => 45],
        ]],
        'doctor' => ['label' => 'معرفی دکتر (قاب کمانی)', 'fields' => [
            'title_1' => ['type' => 'text', 'label' => 'تیتر خط اول'],
            'title_2' => ['type' => 'text', 'label' => 'تیتر خط دوم'],
            'script' => ['type' => 'text', 'label' => 'متن دست‌نویس مسی'],
            'text' => ['type' => 'textarea', 'label' => 'متن'],
            'image' => ['type' => 'media', 'label' => 'عکس دکتر'],
            'sketch' => ['type' => 'bool', 'label' => 'طرح خطی تهران پشت عکس', 'default' => true],
            'badges' => ['type' => 'repeater', 'label' => 'نشان‌ها و افتخارات', 'fields' => [
                'image' => ['type' => 'media', 'label' => 'لوگو (اختیاری)'],
                'title' => ['type' => 'text', 'label' => 'عنوان'],
                'subtitle' => ['type' => 'text', 'label' => 'زیرعنوان'],
            ]],
            'button_text' => ['type' => 'text', 'label' => 'متن دکمه'],
            'button_url' => ['type' => 'url', 'label' => 'لینک دکمه'],
        ]],
        'diamonds' => ['label' => 'خدمات (لوزی‌ها)', 'fields' => [
            'title' => ['type' => 'text', 'label' => 'تیتر'],
            'subtitle' => ['type' => 'text', 'label' => 'زیرتیتر'],
            'items' => ['type' => 'repeater', 'label' => 'لوزی‌ها (۳، ۲، ۱ در هر ردیف)', 'fields' => [
                'label' => ['type' => 'text', 'label' => 'عنوان'],
                'url' => ['type' => 'url', 'label' => 'لینک'],
                'image' => ['type' => 'media', 'label' => 'عکس'],
            ]],
            'catalogue' => ['type' => 'bool', 'label' => 'فهرست همهٔ خدمات زیر لوزی‌ها', 'default' => true],
        ]],
        'feature' => ['label' => 'بخش ویژه با ویدیو (قاب کاغذ پاره)', 'fields' => [
            'kicker' => ['type' => 'text', 'label' => 'خط کوچک بالا'],
            'title' => ['type' => 'text', 'label' => 'تیتر'],
            'text' => ['type' => 'textarea', 'label' => 'متن'],
            'video' => ['type' => 'video', 'label' => 'ویدیو (mp4)'],
            'poster' => ['type' => 'media', 'label' => 'عکس روی ویدیو'],
            'image' => ['type' => 'media', 'label' => 'عکس (اگر ویدیو نباشد)'],
            'button_text' => ['type' => 'text', 'label' => 'متن دکمه'],
            'button_url' => ['type' => 'url', 'label' => 'لینک دکمه'],
        ]],
        'testimonials' => ['label' => 'نظر بیماران', 'fields' => [
            'title_1' => ['type' => 'text', 'label' => 'تیتر خط اول'],
            'title_2' => ['type' => 'text', 'label' => 'تیتر خط دوم'],
            'script' => ['type' => 'text', 'label' => 'متن دست‌نویس مسی'],
            'photo_a' => ['type' => 'media', 'label' => 'عکس اول'],
            'photo_b' => ['type' => 'media', 'label' => 'عکس دوم'],
            'label' => ['type' => 'text', 'label' => 'برچسب روی عکس', 'default' => 'Real Patient'],
            'items' => ['type' => 'repeater', 'label' => 'نظرها', 'fields' => [
                'quote' => ['type' => 'textarea', 'label' => 'متن نظر'],
                'author' => ['type' => 'text', 'label' => 'نام (اختیاری)'],
            ]],
            'more_text' => ['type' => 'text', 'label' => 'متن لینک «بیشتر»'],
            'more_url' => ['type' => 'url', 'label' => 'لینک «بیشتر»'],
        ]],
        'recognized' => ['label' => 'شناخته‌شده (گوشی اینستاگرام و لوگوها)', 'fields' => [
            'title' => ['type' => 'text', 'label' => 'تیتر'],
            'script' => ['type' => 'text', 'label' => 'متن دست‌نویس مسی'],
            'kicker_1' => ['type' => 'text', 'label' => 'خط درشت (بخش معمولی)'],
            'kicker_2' => ['type' => 'text', 'label' => 'خط درشت (بخش پررنگ)'],
            'text' => ['type' => 'textarea', 'label' => 'متن'],
            'button_text' => ['type' => 'text', 'label' => 'متن دکمه'],
            'button_url' => ['type' => 'url', 'label' => 'لینک دکمه'],
            'background' => ['type' => 'media', 'label' => 'عکس پس‌زمینه'],
            'phone_image' => ['type' => 'media', 'label' => 'عکس گوشی (خالی = گوشی ساخته‌شده با عکس‌های پایین)'],
            'phone_images' => ['type' => 'repeater', 'label' => 'عکس‌های داخل گوشی', 'fields' => [
                'image' => ['type' => 'media', 'label' => 'عکس'],
            ]],
            'logos_label' => ['type' => 'text', 'label' => 'عنوان ردیف لوگوها'],
            'logos' => ['type' => 'repeater', 'label' => 'لوگوها', 'fields' => [
                'image' => ['type' => 'media', 'label' => 'لوگو'],
                'alt' => ['type' => 'text', 'label' => 'نام'],
            ]],
        ]],
        'booking' => ['label' => 'رزرو مشاوره (فرم)', 'fields' => [
            'title_1' => ['type' => 'text', 'label' => 'تیتر خط اول'],
            'title_2' => ['type' => 'text', 'label' => 'تیتر خط دوم'],
            'script' => ['type' => 'text', 'label' => 'متن دست‌نویس مسی'],
            'text' => ['type' => 'textarea', 'label' => 'متن'],
            'image' => ['type' => 'media', 'label' => 'عکس (قاب کمانی)'],
            'sketch' => ['type' => 'bool', 'label' => 'طرح خطی تهران کنار عکس', 'default' => true],
            'submit_text' => ['type' => 'text', 'label' => 'متن دکمهٔ ارسال'],
            'note' => ['type' => 'text', 'label' => 'توضیح زیر فرم'],
        ]],
        'page_banner' => ['label' => 'بنر صفحهٔ داخلی', 'fields' => [
            'title_1' => ['type' => 'text', 'label' => 'متن خط اول'],
            'title_2' => ['type' => 'text', 'label' => 'متن خط دوم'],
            'person' => ['type' => 'media', 'label' => 'عکس دکتر'],
            'background' => ['type' => 'media', 'label' => 'پس‌زمینه (خالی = طرح خطی تهران)'],
            'box_text' => ['type' => 'text', 'label' => 'متن کادر گالری'],
            'box_link_text' => ['type' => 'text', 'label' => 'متن لینک کادر'],
            'box_url' => ['type' => 'url', 'label' => 'لینک کادر'],
            'box_images' => ['type' => 'repeater', 'label' => 'عکس‌های کادر گالری', 'fields' => [
                'image' => ['type' => 'media', 'label' => 'عکس'],
            ]],
        ]],
        'rich_text' => ['label' => 'متن', 'fields' => [
            'title' => ['type' => 'text', 'label' => 'تیتر (اختیاری)'],
            'content' => ['type' => 'html', 'label' => 'متن (HTML)'],
        ]],
        'faq' => ['label' => 'پرسش‌های متداول', 'fields' => [
            'title' => ['type' => 'text', 'label' => 'تیتر'],
            'items' => ['type' => 'repeater', 'label' => 'پرسش‌ها', 'fields' => [
                'question' => ['type' => 'text', 'label' => 'پرسش'],
                'answer' => ['type' => 'textarea', 'label' => 'پاسخ'],
            ]],
        ]],
        'gallery' => ['label' => 'گالری قبل و بعد', 'fields' => [
            'title' => ['type' => 'text', 'label' => 'تیتر'],
            'items' => ['type' => 'repeater', 'label' => 'عکس‌ها', 'fields' => [
                'image' => ['type' => 'media', 'label' => 'عکس'],
                'caption' => ['type' => 'text', 'label' => 'توضیح'],
                'url' => ['type' => 'url', 'label' => 'لینک (اختیاری)'],
            ]],
        ]],
        'logos' => ['label' => 'ردیف لوگوها', 'fields' => [
            'items' => ['type' => 'repeater', 'label' => 'لوگوها', 'fields' => [
                'image' => ['type' => 'media', 'label' => 'لوگو'],
                'alt' => ['type' => 'text', 'label' => 'نام'],
                'url' => ['type' => 'url', 'label' => 'لینک (اختیاری)'],
            ]],
        ]],
        'html' => ['label' => 'HTML آزاد', 'fields' => [
            'content' => ['type' => 'html', 'label' => 'HTML'],
        ]],
    ];

    protected $fillable = ['area', 'type', 'title', 'data', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['data' => 'array', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => ContentVersion::bump());
        static::deleted(fn () => ContentVersion::bump());
    }

    /**
     * Active sections of an area. When the area has never been built, the
     * default layout is shown (unsaved), so no page is ever empty.
     *
     * @return Collection<int, Section>
     */
    public static function forArea(string $area): Collection
    {
        try {
            $saved = static::query()->where('area', $area)->orderBy('sort')->get();
        } catch (QueryException) {
            // table not migrated yet (first deploy, before /admin/setup): show the defaults
            return SectionDefaults::for($area);
        }

        if ($saved->isNotEmpty()) {
            return $saved->where('is_active', true)->values();
        }

        return SectionDefaults::for($area);
    }

    /** Whether the area has saved sections (false when the table does not exist yet). */
    public static function areaIsBuilt(string $area): bool
    {
        try {
            return static::query()->where('area', $area)->exists();
        } catch (QueryException) {
            return false;
        }
    }

    public function label(): string
    {
        return self::SCHEMA[$this->type]['label'] ?? $this->type;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->data[$key] ?? null;

        if ($value === null || $value === '' || $value === []) {
            return self::SCHEMA[$this->type]['fields'][$key]['default'] ?? $default;
        }

        return $value;
    }

    public static function isPlaceholder(?string $url): bool
    {
        return $url !== null && in_array(parse_url($url, PHP_URL_HOST), self::PLACEHOLDER_HOSTS, true);
    }

    /** Number of temporary (placeholder) images and videos used in this section. */
    public function placeholderCount(): int
    {
        $count = 0;
        $data = $this->data ?? [];
        array_walk_recursive($data, function ($v) use (&$count) {
            if (is_string($v) && self::isPlaceholder($v)) {
                $count++;
            }
        });

        return $count;
    }
}
