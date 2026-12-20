<?php

namespace App\Support\Seo;

use App\Models\Article;
use App\Support\Url;

/**
 * JSON-LD builders. clinic() reproduces the schema of the WordPress site
 * field by field (ids #clinic and #doctor included), so Google sees the
 * same entity before and after migration.
 */
final class Schema
{
    /** @return array<string, mixed> */
    public static function clinic(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $c = config('clinic');
        $t = $c['i18n'][$locale];
        $home = Url::to('', $locale);
        $root = Url::to('', config('site.default_locale'));

        return [
            '@context' => 'https://schema.org',
            '@type' => ['MedicalClinic', 'Physician'],
            '@id' => $root.'#clinic',
            'name' => $t['clinic_name'],
            'description' => $t['clinic_description'],
            'url' => $home,
            'inLanguage' => $locale,
            'medicalSpecialty' => 'https://schema.org/PlasticSurgery',
            'telephone' => $c['telephone'],
            'email' => $c['email'],
            'image' => $c['image'],
            'hasMap' => $c['map'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $t['street'],
                'addressLocality' => $t['city'],
                'addressRegion' => $t['city'],
                'addressCountry' => 'IR',
            ],
            'geo' => ['@type' => 'GeoCoordinates', ...$c['geo']],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => $t['contact_type'],
                'telephone' => $c['telephones'],
                'availableLanguage' => array_keys(config('site.locales')),
            ],
            'founder' => self::doctor($locale),
            'employee' => ['@id' => $root.'#doctor'],
            'sameAs' => [...$c['social'], $c['map']],
            'logo' => $c['logo'],
            'openingHoursSpecification' => array_map(fn (array $h) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $h['days'],
                'opens' => $h['opens'],
                'closes' => $h['closes'],
            ], $c['opening_hours']),
        ];
    }

    /** @return array<string, mixed> */
    public static function doctor(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $c = config('clinic');
        $t = $c['i18n'][$locale];

        return [
            '@type' => 'Person',
            '@id' => Url::to('', config('site.default_locale')).'#doctor',
            'name' => $t['doctor_name'],
            'jobTitle' => $t['job_title'],
            'url' => Url::to('', $locale),
            'image' => $c['image'],
            'sameAs' => $c['social'],
            'identifier' => ['@type' => 'PropertyValue', 'propertyID' => $t['council_label'], 'value' => $c['medical_council_no']],
            'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => $t['alumni_of']],
            'hasCredential' => array_map(fn (array $cr) => [
                '@type' => 'EducationalOccupationalCredential',
                'credentialCategory' => $cr[0],
                'name' => $cr[1],
            ], $t['credentials']),
            'memberOf' => array_map(fn (string $n) => ['@type' => 'Organization', 'name' => $n], $t['member_of']),
        ];
    }

    /**
     * @param  list<array{0: string, 1: ?string}>  $items
     * @return array<string, mixed>
     */
    public static function breadcrumbList(array $items): array
    {
        $list = [];

        foreach (array_values($items) as $i => [$name, $url]) {
            $list[] = array_filter([
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $name,
                'item' => $url ?? Url::current(),
            ]);
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    /**
     * MedicalWebPage for an article reviewed by the doctor: the medical
     * reviewer and author are the same person (#doctor).
     *
     * @return array<string, mixed>
     */
    public static function article(Article $article): array
    {
        $doctor = ['@id' => Url::to('', config('site.default_locale')).'#doctor'];

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->metaDescription(),
            'inLanguage' => $article->locale,
            'mainEntityOfPage' => $article->url(),
            'image' => $article->image_url,
            'datePublished' => $article->published_at?->toAtomString(),
            'dateModified' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
            'author' => $doctor,
            'publisher' => ['@id' => Url::to('', config('site.default_locale')).'#clinic'],
        ]);
    }

    /**
     * @param  list<array{0: string, 1: string}>  $items  [question, answer]
     * @return array<string, mixed>
     */
    public static function faqPage(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $qa) => [
                '@type' => 'Question',
                'name' => $qa[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
            ], $items),
        ];
    }

    /** @param  array<string, mixed>  $schema */
    public static function toJson(array $schema): string
    {
        // JSON_HEX_TAG: a "</script>" inside a value can never close the tag
        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }
}
