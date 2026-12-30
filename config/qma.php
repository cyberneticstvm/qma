<?php

return [
    'site' => 'https://qmakollam.org',
    'indexable' => env('QMA_INDEXABLE', false),
    'description' => 'Quilon Management Association connects management professionals and organisations in Kollam, Alappuzha and Pathanamthitta.',
    'email' => 'secretary@qmakollam.org',
    'facebook' => 'https://www.facebook.com/quilon.associatn/',
    'postal_address' => ['Post Box No. 83', 'Kollam 691001, Kerala'],
    'enquiry_topics' => [
        'general' => 'General enquiry',
        'membership' => 'Membership',
        'programmes' => 'Programmes and events',
    ],
    'navigation' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Membership', 'route' => 'membership'],
        ['label' => 'Leadership', 'route' => 'leadership'],
        ['label' => 'News & Events', 'route' => 'news'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Downloads', 'route' => 'downloads'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],
    'banners' => [
        [
            'image' => 'convention.jpg',
            'caption' => 'Annual Management Convention',
            'alt' => 'Panel members on stage at the Quilon Management Association convention',
        ],
        [
            'image' => 'lamp-lighting.jpg',
            'caption' => 'Opening ceremony',
            'alt' => 'QMA guests light a traditional lamp to open a programme',
        ],
        [
            'image' => 'recognition.jpg',
            'caption' => 'Member recognition',
            'alt' => 'A recipient accepts a certificate at a QMA function',
        ],
    ],
    'activities' => [
        ['title' => 'Management seminars', 'body' => 'Hear from practitioners and explore issues shaping management in Kerala.'],
        ['title' => 'Professional networking', 'body' => 'Meet members from different industries and share what works in practice.'],
        ['title' => 'Industry visits', 'body' => 'See how local organisations operate and learn from their teams.'],
    ],
    'featured_news' => ['installation-of-office-bearers-2026', 'indias-new-labour-codes', 'new-year-celebration-family-meet'],
    'memberships' => [
        ['title' => 'Professional & individual', 'body' => 'The association lists professional and individual membership as separate categories. See the eligibility rules for your category.'],
        ['title' => 'Organisation', 'body' => 'Organisation membership includes corporate and associate corporate categories.'],
        ['title' => 'Life membership', 'body' => 'Eligible organisation and ordinary individual members may apply for life membership.'],
    ],
    'gallery' => [
        ['image' => 'committee.jpg', 'caption' => 'Office bearer installation', 'alt' => 'QMA committee members gathered for a group photograph'],
        ['image' => 'lamp-lighting.jpg', 'caption' => 'Opening ceremony', 'alt' => 'A guest lights a traditional brass lamp during a QMA programme'],
        ['image' => 'recognition.jpg', 'caption' => 'Member recognition', 'alt' => 'QMA members present a certificate to a recipient'],
    ],
    'featured_downloads' => ['monthly-programme-agm-2026', 'health-awareness'],
];
