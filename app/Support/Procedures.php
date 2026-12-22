<?php

namespace App\Support;

/**
 * Procedure catalogue (config/procedures.php) resolved for one language:
 * labels, page URLs and category images. Items without a page in that
 * language are skipped.
 */
final class Procedures
{
    /**
     * @return list<array{key: string, label: string, url: string, image: string, gallery: string, items: list<array{label: string, url: string}>}>
     */
    public static function categories(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $en = $locale === 'en';
        $out = [];

        foreach (config('procedures') as $key => $category) {
            $items = [];

            foreach ($category['items'] as [$enSlug, $faSlug, $enLabel, $faLabel]) {
                $slug = $en ? $enSlug : $faSlug;

                if ($slug !== null) {
                    $items[] = ['label' => $en ? $enLabel : $faLabel, 'url' => Url::to($slug, $locale)];
                }
            }

            if ($items === []) {
                continue;
            }

            $out[] = [
                'key' => $key,
                'label' => $category['label'][$locale] ?? $category['label']['en'],
                'url' => $items[0]['url'],
                'image' => self::media($category['image']),
                'gallery' => self::media($category['gallery'][$locale] ?? $category['image']),
                'items' => $items,
            ];
        }

        return $out;
    }

    /**
     * The category whose list contains this page, for the sidebar.
     *
     * @return array{key: string, label: string, url: string, image: string, gallery: string, items: list<array{label: string, url: string}>}|null
     */
    public static function categoryFor(string $url, ?string $locale = null): ?array
    {
        foreach (self::categories($locale) as $category) {
            foreach ($category['items'] as $item) {
                if ($item['url'] === $url) {
                    return $category;
                }
            }
        }

        return null;
    }

    /** URL of a file in the WordPress uploads folder (kept at the same address after migration). */
    public static function media(string $path): string
    {
        return rtrim((string) config('site.media_base'), '/').'/wp-content/uploads/'.ltrim($path, '/');
    }
}
