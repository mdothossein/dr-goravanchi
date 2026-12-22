<?php

/*
 * Procedure catalogue for menus, the home page and the footer.
 * Slugs are the live WordPress slugs of each language (they differ in places:
 * "breast-lift" vs "breast-lift-mastopexy"). null = no page in that language.
 *
 * Each item: [en_slug, fa_slug, en_label, fa_label]
 * image   = text-free photo for the home diamonds (same in both languages).
 * gallery = the sidebar gallery banner of each language, exactly as on the live site
 *           (Persian proc-* pictures, English *-gallery-en pictures; the words are part of the picture).
 */

return [
    'nose' => [
        'label' => ['en' => 'Rhinoplasty', 'fa' => 'جراحی بینی'],
        'image' => '2026/08/6896d7b8-c03f-4564-a105-e5742058cff7.jpg',
        'gallery' => ['fa' => '2026/08/oie_101913142Un3WV8l-1.jpg', 'en' => '2026/09/rhinoplasty-gallery-en.jpg'],
        'items' => [
            ['rhinoplasty', 'rhinoplasty', 'Rhinoplasty', 'رینوپلاستی'],
            ['revision-rhinoplasty', 'revision-rhinoplasty', 'Revision Rhinoplasty', 'رینوپلاستی ترمیمی'],
            ['male-rhinoplasty', 'male-rhinoplasty', 'Male Rhinoplasty', 'رینوپلاستی مردان'],
        ],
    ],
    'face' => [
        'label' => ['en' => 'Face', 'fa' => 'صورت'],
        'image' => '2026/08/a90b92d7-2422-4758-8dcb-064349154ea9.jpg',
        'gallery' => ['fa' => '2026/08/proc-face.jpg', 'en' => '2026/08/3b01407b-71f0-4132-8be4-13a21b6ef7dc.jpg'],
        'items' => [
            ['face-lift', 'face-lift', 'Facelift', 'لیفت صورت'],
            ['neck-lift-neck-contouring', 'neck-lift-neck-contouring', 'Neck Lift', 'لیفت گردن'],
            ['eyelid-surgery-blepharoplasty', 'eyelid-surgery-blepharoplasty', 'Eyelid Surgery', 'جراحی پلک'],
            ['brow-lift', 'brow-lift', 'Brow Lift', 'لیفت ابرو'],
            ['facial-fat-transfer', 'facial-fat-transfer', 'Facial Fat Transfer', 'تزریق چربی صورت'],
            ['facial-implants-chin-cheek-jaw-augmentation', 'facial-implants-chin-cheek-jaw-augmentation', 'Chin, Cheek & Jaw Implants', 'پروتز چانه، گونه و فک'],
            ['ear-contouring-otoplasty', 'ear-contouring-otoplasty', 'Otoplasty', 'جراحی زیبایی گوش'],
        ],
    ],
    'breast' => [
        'label' => ['en' => 'Breast', 'fa' => 'سینه'],
        'image' => '2026/08/e819bd76-b353-4be7-acd5-6007aabec2ff.jpg',
        'gallery' => ['fa' => '2026/08/proc-breast-full.jpg', 'en' => '2026/09/breast-surgery-gallery-en.jpg'],
        'items' => [
            ['breast-augmentation', 'breast-augmentation', 'Breast Augmentation', 'افزایش حجم سینه'],
            ['breast-lift-mastopexy', 'breast-lift', 'Breast Lift', 'لیفت سینه'],
            ['breast-reduction', 'breast-reduction', 'Breast Reduction', 'کاهش حجم سینه'],
            ['breast-implant-exchange', 'breast-implant-exchange', 'Implant Exchange', 'تعویض پروتز سینه'],
            ['male-breast-gynecomastia', 'male-breast-reduction-gynecomastia', 'Gynecomastia', 'ژینکوماستی'],
            ['nipple-procedures-nipple-reductioncorrection', 'nipple-procedures-nipple-reductioncorrection', 'Nipple Correction', 'اصلاح نوک سینه'],
        ],
    ],
    'body' => [
        'label' => ['en' => 'Body', 'fa' => 'بدن'],
        'image' => '2026/08/17f24c08-b15d-4560-8cb9-a60cfa68d932.jpg',
        'gallery' => ['fa' => '2026/08/proc-body.jpg', 'en' => '2026/09/abdomen-body-gallery-en.jpg'],
        'items' => [
            ['liposuction', 'liposuction', 'Liposuction', 'لیپوساکشن'],
            ['tummy-tuck-abdominoplasty', 'tummy-tuckabdominoplasty', 'Tummy Tuck', 'ابدومینوپلاستی'],
            ['buttock-lift-augmentation', 'but-aug', 'Buttock Lift & Augmentation', 'جراحی باسن'],
            ['arm-lift-brachioplasty', 'arm-lift-brachioplasty', 'Arm Lift', 'لیفت بازو'],
            ['thigh-lift', 'thigh-lift', 'Thigh Lift', 'لیفت ران'],
            ['post-bariatric-body-contouring', 'body-contouring-after-weight-loss', 'Body Contouring After Weight Loss', 'فرم‌دهی بدن پس از کاهش وزن'],
            ['fat-injection', 'fat-injections', 'Fat Injection', 'تزریق چربی'],
            ['labiaplasty', 'labiaplasty', 'Labiaplasty', 'لابیاپلاستی'],
        ],
    ],
    'skin' => [
        'label' => ['en' => 'Skin', 'fa' => 'پوست'],
        'image' => '2026/08/3cd4f4de-1db5-4ab7-864d-a5fa98462932.jpg',
        'gallery' => ['fa' => '2026/08/oie_10185811CfUx1Die.jpg', 'en' => '2026/09/skin-rejuvenation-gallery-en.jpg'],
        'items' => [
            ['skin-care', 'skin-care', 'Skin Care', 'مراقبت از پوست'],
            ['botox-cosmetic', 'botox-cosmetic', 'Botox', 'بوتاکس'],
            ['dermal-fillers-juvederm-restylane-radiesse-sculptra-etc', 'dermal-fillers-juvederm-restylane-radiesse-sculptra-etc', 'Dermal Fillers', 'فیلر'],
            ['lip-enhancement', 'lip-enhancement', 'Lip Enhancement', 'حجم‌دهی لب'],
            ['laser-skin-resurfacing', 'laser-skin-resurfacing-and-skin-tightening', 'Laser Resurfacing', 'لیزر جوان‌سازی پوست'],
            ['acne-scar-removal-and-prevention', 'acne-scar-removal', 'Acne Scar Treatment', 'درمان اسکار آکنه'],
            ['laser-hair-removal', 'laser-hair-removal', 'Laser Hair Removal', 'لیزر موهای زائد'],
            ['tatشtattoo-removal-with-medlite-laser', 'tattoo-removal-with-medlite-laser', 'Tattoo Removal', 'پاک‌کردن تاتو'],
            ['hand-rejuvenation', 'hand-rejuvenation', 'Hand Rejuvenation', 'جوان‌سازی دست'],
        ],
    ],
    'reconstructive' => [
        'label' => ['en' => 'Reconstructive', 'fa' => 'ترمیمی'],
        'image' => '2026/08/0dd041e7-c444-4d72-a591-f6a125295769.jpg',
        'gallery' => ['fa' => '2026/08/oie_1019312441Bv2B7J.jpg', 'en' => '2026/09/reconstructive-surgery-gallery-en.jpg'],
        'items' => [
            ['hand-reconstruction', 'hand-reconstruction', 'Hand Surgery', 'جراحی ترمیمی دست'],
            ['burn-and-complex-wound-care', 'burn-and-complex-wound-care', 'Burn & Wound Care', 'درمان سوختگی و زخم'],
            ['maxillofacial-surgery-and-fractures', 'maxillofacial-surgery-procedures-and-fractures', 'Maxillofacial Surgery', 'جراحی فک و صورت'],
            ['facial-trauma', null, 'Facial Trauma', null],
            ['cleft-lip-palate', 'cleft-lip-and-palate-repair', 'Cleft Lip & Palate', 'شکاف لب و کام'],
            ['peripheral-nerve-reconstruction', 'peripheral-nerve-reconstruction', 'Nerve Reconstruction', 'ترمیم اعصاب محیطی'],
            ['migraine-surgery', 'migraine-surgery', 'Migraine Surgery', 'جراحی میگرن'],
            [null, 'breast-cancer-reconstruction', null, 'بازسازی سینه پس از سرطان'],
        ],
    ],
];
