@extends('layouts.app')
@section('title', $title)
@section('meta-title', $metaTitle)
@section('meta-description', $metaDescription)
@section('meta-keywords', $metaKeywords)

@section('og-locale', $ogLocale ?? 'en_US')
@section('og-type', $ogType ?? 'website')
@section('og-site-name', $ogSiteName ?? 'BriskBrain')
@section('og-url', $ogUrl ?? url()->current())
@section('og-title', $ogTitle ?? $metaTitle)
@section('og-description', $ogDescription ?? $metaDescription)

@section('content')
@include('frontend.partials.tech-page', [
    'slug' => 'laravel-development',
    'hero' => [
        'title' => '',
        'highlight' => 'Laravel',
        'titleEnd' => 'Development Company',
        'lead' => 'Custom Laravel web applications, SaaS platforms and APIs built to be fast, secure and easy to scale, by a team with 14 years of PHP experience.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'Laravel Development Services', 'body' => [
            'BriskBrain Technologies is a <b>Laravel development company</b> in Ahmedabad, India, building custom web applications for startups and businesses worldwide. From business portals and booking systems to multi-tenant SaaS products, we use Laravel to deliver clean, well-tested code that is easy to maintain and grow.',
            'Our Laravel developers work across the full stack: database design, REST APIs, admin panels, payment gateways, third-party integrations, queues and cloud deployment. Whether you need a new application, new features for an existing one, or an upgrade to the latest Laravel version, we turn complex requirements into reliable software, on time.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our Laravel Development Services', 'items' => [
            'Custom Web Applications', 'SaaS Application Development', 'REST API Development', 'Enterprise Applications',
            'Admin Panels & Dashboards', 'eCommerce Development', 'Payment Gateway Integration', 'Third-Party API Integration',
            'Laravel Upgrades & Migration', 'Maintenance & Support',
        ]],
        ['type' => 'features', 'eyebrow' => 'Why BriskBrain', 'title' => 'Why Choose BriskBrain for Laravel Development', 'items' => [
            ['bi-award', 'Experienced Laravel Developers', 'A team with 14 years of PHP experience and dozens of Laravel projects delivered for clients worldwide.'],
            ['bi-shield-check', 'Secure, Clean Code', 'We follow Laravel best practices for validation, authentication and data protection, so your app stays secure.'],
            ['bi-graph-up-arrow', 'Built to Scale', 'Caching, queues and optimised database queries keep your application fast as your users grow.'],
            ['bi-headset', 'Ongoing Support', 'After launch, we stay available for bug fixes, upgrades and new features.'],
        ]],
        ['type' => 'faq', 'title' => 'Laravel Development FAQs', 'items' => [
            ['How much does a Laravel website or application cost?', 'It depends on the features you need. A simple business application costs far less than a multi-tenant SaaS platform. Share your requirements and we will send a free, detailed quote with a clear timeline.'],
            ['Can I hire a dedicated Laravel developer?', 'Yes. You can hire our Laravel developers full-time, part-time or by the hour, and they will work directly with your team.'],
            ['Can you upgrade my old Laravel application to the latest version?', 'Yes. We upgrade older Laravel applications step by step, update packages and fix breaking changes, so your app stays secure and supported.'],
            ['Do you provide support after launch?', 'Yes. We offer ongoing maintenance and support, including bug fixes, security updates, performance tuning and new features.'],
        ]],
    ],
    'works' => [
        ['Deliverywale', 'Laravel', 'deliverywale.webp', '#'],
        ['Khello', 'Laravel', 'khello.webp', 'https://khello.com.au/'],
        ['Celergen Swiss', 'Laravel', 'celergen.webp', 'https://celergenswiss.com/'],
        ['Swiss Caviarlieri', 'Laravel', 'caviarlieri.webp', 'http://51.21.188.137/'],
        // ['Klotho', 'Laravel', 'klotho.webp', 'http://13.61.248.76/'],
        // ['Clickwik', 'Laravel', 'clickwik.webp', 'https://clickwik.in/'],
        ['Nchealthhub', 'Laravel', 'nclhealth.webp', 'https://www.nchealthhub.com/'],
        ['Asset Tracking Management', 'Laravel', 'Assets-Management.webp', null],
    ],
])
@endsection
