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
    'slug' => 'codeigniter-development',
    'hero' => [
        'title' => '',
        'highlight' => 'CodeIgniter',
        'titleEnd' => 'Development Company',
        'lead' => 'Lightweight, fast and secure CodeIgniter web applications, built and maintained by an experienced PHP team.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'CodeIgniter Development Services', 'body' => [
            'BriskBrain Technologies is a <b>CodeIgniter development company</b> in Ahmedabad, India. Our developers build fast, secure web applications, portals and APIs on CodeIgniter 3 and CodeIgniter 4 for clients in more than 10 countries.',
            'CodeIgniter is a lightweight PHP framework, ideal for applications that need to be quick to build and quick to load. We also maintain and upgrade existing CodeIgniter projects, including moving older CodeIgniter 3 applications to CodeIgniter 4.',
            'You can hire our CodeIgniter developers full-time, part-time or by the hour. Reach our team by email at <a href="mailto:hello@briskbraintech.com">hello@briskbraintech.com</a>, by phone or on WhatsApp.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our CodeIgniter Development Services', 'items' => [
            'Custom Web Applications', 'CodeIgniter 4 Development', 'CodeIgniter 3 to 4 Upgrade', 'REST API Development',
            'Admin Panels & CRM', 'eCommerce Development', 'Third-Party Integration', 'Maintenance & Support',
        ]],
        ['type' => 'list', 'eyebrow' => 'Why CodeIgniter', 'title' => 'Why Choose CodeIgniter for Your Web Application', 'items' => [
            'Open source and lightweight', 'Fast performance', 'Modular, easy-to-maintain codebase', 'Built-in XSS and CSRF security',
            'Search-engine-friendly URLs', 'Easy to debug and extend', 'Role-based access control', 'Quick development time',
        ]],
        ['type' => 'faq', 'title' => 'CodeIgniter Development FAQs', 'items' => [
            ['Is CodeIgniter still a good choice today?', 'Yes, for many projects. CodeIgniter 4 is actively maintained, fast and simple, which makes it a good fit for small to medium applications and APIs that need quick delivery.'],
            ['Can you upgrade my CodeIgniter 3 application to CodeIgniter 4?', 'Yes. We migrate your code, database and features to CodeIgniter 4 and test everything, so your application runs on a supported, secure version.'],
            ['Can I hire a dedicated CodeIgniter developer?', 'Yes. Our CodeIgniter developers are available full-time, part-time or on an hourly basis.'],
            ['Do you maintain existing CodeIgniter projects built by others?', 'Yes. We review the existing code, fix bugs, improve security and add new features to applications built by other developers.'],
        ]],
    ],
    'works' => [
        ['Fornebu Pizza', 'CodeIgniter', 'fornebu-pizza.webp', 'https://fornebu.pizza.no/'],
        ['Vocalegalglobal', 'CodeIgniter', 'Vocalegalglobal.webp', 'https://www.vocalegalglobal.com/'],
        // ['Plasticblades and scraperite', 'CodeIgniter / Magento', 'plasticblades.webp', 'https://resellers.scraperite.com/plasticblades/'],
    ],
])
@endsection
