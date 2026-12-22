<?php

namespace App\Support\Builder;

use App\Models\Section;
use App\Support\Procedures;
use App\Support\Url;
use Illuminate\Database\Eloquent\Collection;

/**
 * Default section layout of each area (the reference design, section by
 * section). Shown until the area is built in the admin, and saved by the
 * admin's "build default layout" button so every text and image can then be
 * edited.
 *
 * Content: the clinic's own text and photos wherever they exist; where not,
 * temporary stand-ins from the reference site (marked "temporary" in the
 * admin, to be replaced).
 */
final class SectionDefaults
{
    private const G = 'https://www.ghavamiplasticsurgery.com/wp-content/gm-img/';

    /** @return Collection<int, Section> */
    public static function for(string $area): Collection
    {
        $rows = self::rows($area);

        return new Collection(array_map(
            fn (array $row, int $i) => new Section(['area' => $area, 'type' => $row[0], 'data' => $row[1], 'sort' => $i, 'is_active' => true]),
            $rows,
            array_keys($rows),
        ));
    }

    /** @return list<array{0: string, 1: array<string, mixed>}> */
    public static function rows(string $area): array
    {
        return match (true) {
            $area === 'home:en' => self::home('en'),
            $area === 'home:fa' => self::home('fa'),
            in_array($area, ['banner:en', 'banner:fa'], true) => [self::banner(substr($area, -2))],
            in_array($area, ['after:en', 'after:fa'], true) => [self::booking(substr($area, -2))],
            $area === 'footer' => [['logos', ['items' => self::footerLogos()]]],
            default => [],
        };
    }

    /** @return list<array{0: string, 1: array<string, mixed>}> */
    private static function home(string $locale): array
    {
        $en = $locale === 'en';
        $c = config('clinic');
        $t = $c['i18n'][$locale];
        $img = fn (string $f) => Procedures::media('2026/08/'.$f);
        $about = Url::to($en ? 'about-us' : 'درباره-دکتر-فرهود-گوراوانچی', $locale);

        return [
            ['hero', [
                'eyebrow' => $t['doctor_name'].' · '.($en ? 'Plastic, Aesthetic & Reconstructive Surgeon in Tehran' : 'فوق تخصص جراحی پلاستیک، زیبایی و ترمیمی در الهیه تهران'),
                'name' => $en ? 'Goravanchi' : 'گوراوانچی',
                'script' => $en ? 'Plastic Surgery' : 'جراحی پلاستیک',
                'video' => self::G.'v1080/themes/ghavamiplasticsurgery_com/static/videos/ghavami_selects_new3.mp4.t35saeb.mp4',
                'poster' => self::G.'w1440/themes/ghavamiplasticsurgery_com/static/home-sections/01-component/assets/images/image-3.jpg.t17j3e.webp',
                'image' => $img('0dd041e7-c444-4d72-a591-f6a125295769.jpg'),
                'overlay' => 45,
            ]],
            ['doctor', [
                'title_1' => $en ? 'Natural' : 'نتیجهٔ',
                'title_2' => $en ? 'Results' : 'طبیعی',
                'script' => $t['doctor_name'],
                'text' => __('home.doctor_text', [], $locale),
                'image' => $c['image'],
                'sketch' => true,
                'badges' => [
                    ['image' => $img('11111111.jpg'), 'title' => '', 'subtitle' => ''],
                    ['title' => __('home.badge_board', [], $locale), 'subtitle' => __('home.badge_board_sub', [], $locale)],
                    ['title' => __('home.badge_uni', [], $locale), 'subtitle' => __('home.badge_uni_sub', [], $locale)],
                    ['title' => __('home.badge_council', [], $locale), 'subtitle' => __('home.badge_council_sub', ['no' => $en ? $c['medical_council_no'] : fa_digits($c['medical_council_no'])], $locale)],
                ],
                'button_text' => $en ? 'Learn more' : 'بیشتر بخوانید',
                'button_url' => $about,
            ]],
            ['diamonds', [
                'title' => __('home.procedures_title', [], $locale),
                'subtitle' => __('home.procedures_sub', [], $locale),
                'items' => array_map(fn ($cat) => ['label' => $cat['label'], 'url' => $cat['url'], 'image' => $cat['image']], Procedures::categories($locale)),
                'catalogue' => true,
            ]],
            ['feature', [
                'kicker' => __('home.aesthetic_kicker', [], $locale),
                'title' => __('home.aesthetic_title', [], $locale),
                'text' => __('home.aesthetic_text', [], $locale),
                'video' => self::G.'v720/themes/ghavamiplasticsurgery_com/static/videos/ghavami-homepage-medspa-video.mp4.t4355bb.mp4',
                'poster' => self::G.'orig/themes/ghavamiplasticsurgery_com/static/home-sections/04-component/assets/images/ghavami-homepage-medspa-thumbnail.jpg.t43534.webp',
                'button_text' => $en ? 'Learn more' : 'بیشتر بخوانید',
                'button_url' => Url::to('skin-care', $locale),
            ]],
            ['testimonials', [
                'title_1' => __('home.reviews_title_1', [], $locale),
                'title_2' => __('home.reviews_title_2', [], $locale),
                'script' => __('home.reviews_script', [], $locale),
                'photo_a' => self::G.'w480/themes/ghavamiplasticsurgery_com/static/home-sections/05-component/assets/images/image-1.jpg.t17j3h.webp',
                'photo_b' => self::G.'w480/uploads/sites/305/2025/10/BW_IMAGE_TWO-1.png.t3ksl0b.webp',
                'label' => __('home.reviews_label', [], $locale),
                'items' => [
                    ['quote' => __('home.reviews_placeholder', [], $locale), 'author' => ''],
                    ['quote' => __('home.reviews_placeholder', [], $locale), 'author' => ''],
                ],
                'more_text' => __('home.reviews_more', [], $locale),
                'more_url' => '',
            ]],
            ['recognized', [
                'title' => __('home.recognized_title', [], $locale),
                'script' => __('home.recognized_script', [], $locale),
                'kicker_1' => __('home.recognized_kicker_1', [], $locale),
                'kicker_2' => __('home.recognized_kicker_2', [], $locale),
                'text' => __('home.recognized_text', [], $locale),
                'button_text' => 'Instagram',
                'button_url' => 'https://www.instagram.com/dr.goravanchi/',
                'background' => self::G.'orig/uploads/sites/305/2025/10/instagram-media-bg.png.t3q65sb.webp',
                'phone_image' => '',
                'phone_images' => array_map(fn ($f) => ['image' => $img($f)], [
                    '3cd4f4de-1db5-4ab7-864d-a5fa98462932.jpg', '6896d7b8-c03f-4564-a105-e5742058cff7.jpg', 'e819bd76-b353-4be7-acd5-6007aabec2ff.jpg',
                    '17f24c08-b15d-4560-8cb9-a60cfa68d932.jpg', 'a90b92d7-2422-4758-8dcb-064349154ea9.jpg', 'd3b2d967-de44-48aa-a846-a43addd9b60b.jpg',
                    '2a02d7ae-c21e-46c3-8919-99df6d037a76.jpg', '0dd041e7-c444-4d72-a591-f6a125295769.jpg', 'da27078c-5dc1-4870-9ae4-5d18e52fc062.jpg',
                ]),
                'logos_label' => $en ? 'Featured in' : 'در رسانه‌ها',
                'logos' => array_map(fn ($n) => ['image' => self::G."orig/themes/ghavamiplasticsurgery_com/static/images/media-logo-{$n}@2x.png.t17iy".['2' => 'pb', '3' => 'ib', '4' => 'nb', '5' => 'gb', '6' => 'jb', '7' => 'gb', '8' => 'nb'][$n].'.webp', 'alt' => ''], ['2', '3', '4', '5', '6', '7', '8']),
            ]],
            self::booking($locale),
        ];
    }

    /** @return array{0: string, 1: array<string, mixed>} */
    private static function booking(string $locale): array
    {
        return ['booking', [
            'title_1' => __('home.book_title_1', [], $locale),
            'title_2' => __('home.book_title_2', [], $locale),
            'script' => __('home.book_script', [], $locale),
            'text' => __('home.book_text', [], $locale),
            'image' => Procedures::media('2026/08/d3b2d967-de44-48aa-a846-a43addd9b60b.jpg'),
            'submit_text' => __('home.form_submit', [], $locale),
            'note' => __('home.form_note', [], $locale),
        ]];
    }

    /** @return array{0: string, 1: array<string, mixed>} */
    private static function banner(string $locale): array
    {
        $en = $locale === 'en';

        return ['page_banner', [
            'title_1' => $en ? 'Top Aesthetic Surgeon' : 'فوق تخصص جراحی پلاستیک',
            'title_2' => $en ? 'Tehran' : 'الهیه، تهران',
            'person' => config('clinic.image'),
            'background' => '',
            'box_text' => $en ? 'See Our Before & After Gallery' : 'گالری قبل و بعد را ببینید',
            'box_link_text' => $en ? 'Our results' : 'نتایج ما',
            'box_url' => Url::to('', $locale),
            'box_images' => [
                ['image' => self::G.'w480/uploads/sites/305/2025/10/slide1.png.t3q9x4b.webp'],
            ],
        ]];
    }

    /**
     * The doctor's own memberships only (cut out of the live site's 11111111.jpg, white on transparent).
     * Files live in public/brand on the host (see README).
     *
     * @return list<array{image: string, alt: string}>
     */
    private static function footerLogos(): array
    {
        return [
            ['image' => '/brand/iran-surgeons-association.webp', 'alt' => 'Iranian Surgical Society'],
            ['image' => '/brand/iran-plastic-surgeons-society.webp', 'alt' => 'Iranian Society of Plastic and Aesthetic Surgeons'],
            ['image' => '/brand/asaps-member.webp', 'alt' => 'Member of the American Society for Aesthetic Plastic Surgery'],
        ];
    }
}
