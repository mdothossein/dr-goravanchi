<?php

/*
 * Clinic and doctor facts, copied from the live WordPress schema
 * (functions.php of the child theme) on 2026-12-20. Keep them identical
 * so structured data does not change on migration day.
 *
 * Doctor's English name is "Dr. Farhood Goravanchi" (not Farhoud).
 */

return [
    'telephone' => '+98-21-26293900',
    'telephones' => ['+98-21-26293900', '+98-21-22668100', '+98-21-22668101', '+98-21-22668102'],
    'email' => 'info@dr-goravanchi.com',
    'whatsapp' => 'https://wa.me/989120386704',
    'map' => 'https://maps.app.goo.gl/RHRGkAA5tSWZhDQG9',
    'geo' => ['latitude' => '35.786313', 'longitude' => '51.426688'],
    'image' => 'https://dr-goravanchi.com/wp-content/uploads/2026/08/IMG_20191211_214957_517.jpg',
    'logo' => 'https://dr-goravanchi.com/wp-content/uploads/2026/08/869d7322-dddf-4d46-8754-3c0bb95346f0.jpg',
    'social' => ['https://www.instagram.com/dr.goravanchi/', 'https://t.me/drgoravanchi'],
    'medical_council_no' => '76673',
    'opening_hours' => [
        ['days' => ['Saturday', 'Monday', 'Wednesday'], 'opens' => '09:00', 'closes' => '17:00'],
    ],

    'i18n' => [
        'fa' => [
            'clinic_name' => 'کلینیک جراحی پلاستیک دکتر فرهود گوراوانچی',
            'clinic_description' => 'کلینیک جراحی پلاستیک، زیبایی و ترمیمی دکتر فرهود گوراوانچی در الهیه تهران.',
            'street' => 'الهیه، مریم شرقی، خیابان امین، مجتمع SMP، طبقه ۴، واحد A',
            'city' => 'تهران',
            'contact_type' => 'نوبت‌دهی',
            'doctor_name' => 'دکتر فرهود گوراوانچی',
            'job_title' => 'فوق تخصص جراحی پلاستیک، زیبایی و ترمیمی',
            'council_label' => 'شماره نظام پزشکی',
            'alumni_of' => 'دانشگاه علوم پزشکی شهید بهشتی',
            'credentials' => [
                ['بورد فوق تخصصی', 'بورد فوق تخصص جراحی پلاستیک، زیبایی و ترمیمی'],
                ['بورد تخصصی', 'بورد تخصص جراحی عمومی'],
            ],
            'member_of' => ['انجمن جراحان پلاستیک و زیبایی ایران', 'جامعه جراحان ایران'],
        ],
        'en' => [
            'clinic_name' => 'Dr. Farhood Goravanchi Plastic Surgery Clinic',
            'clinic_description' => 'Plastic, reconstructive and aesthetic surgery clinic of Dr. Farhood Goravanchi in Elahieh, Tehran.',
            'street' => 'Elahieh, Maryam Sharghi St., Amin St., SMP Complex, 4th Floor, Unit A',
            'city' => 'Tehran',
            'contact_type' => 'appointments',
            'doctor_name' => 'Dr. Farhood Goravanchi',
            'job_title' => 'Plastic, Reconstructive and Aesthetic Surgeon',
            'council_label' => 'Medical Council of Iran No.',
            'alumni_of' => 'Shahid Beheshti University of Medical Sciences',
            'credentials' => [
                ['Board Certification', 'Subspecialty Board in Plastic, Reconstructive and Aesthetic Surgery'],
                ['Board Certification', 'Specialty Board in General Surgery'],
            ],
            'member_of' => ['Iranian Society of Plastic and Aesthetic Surgeons', 'Iranian Surgical Society'],
        ],
    ],
];
