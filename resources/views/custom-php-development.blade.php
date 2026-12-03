@extends('layouts.app')
@section('title', $metaTitle)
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
    'slug' => 'custom-php-development',
    'hero' => [
        'title' => 'Custom',
        'highlight' => 'PHP',
        'titleEnd' => 'Development Company',
        'lead' => 'Dynamic, database-driven and high-performance PHP web applications, tailored to the way your business works.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'Custom PHP Web Application Development', 'body' => [
            'BriskBrain Technologies is a <b>custom PHP development company</b> in Ahmedabad, India, with 14 years of experience building dynamic, database-driven web applications. We have built online business applications, eCommerce systems, content management systems, URL scanning tools and back-office systems for clients worldwide.',
            'When an off-the-shelf platform does not fit, custom PHP gives you exactly the features you need. We use modern PHP, MySQL and agile methods to deliver secure, well-documented applications that are easy to maintain.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our Custom PHP Development Services', 'items' => [
            'Custom Web Applications', 'Database-Driven Websites', 'Content Management Systems', 'eCommerce Solutions',
            'REST API Development', 'Third-Party Integration', 'Legacy PHP Modernization', 'PHP Version Upgrades',
            'Performance Optimization', 'Maintenance & Support',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our approach', 'title' => 'How We Build Your PHP Application', 'items' => [
            'We study your business process first, so the software fits the way you work.',
            'We design clean, secure database structures with MySQL that scale as your data grows.',
            'We write well-documented, simple code that any developer can maintain later.',
            'We test every feature and support you after launch with fixes and improvements.',
        ]],
        ['type' => 'faq', 'title' => 'Custom PHP Development FAQs', 'items' => [
            ['Should I choose custom PHP or a framework like Laravel?', 'For most new projects we recommend a framework such as Laravel, because it speeds up development and improves security. Custom PHP makes sense for small, specialised tools or when extending an existing custom system. We advise you honestly based on your needs.'],
            ['Can you upgrade my old PHP application to PHP 8?', 'Yes. We update outdated code, fix compatibility issues and test thoroughly, so your application runs securely on a supported PHP version.'],
            ['Can you work on a PHP project built by another developer?', 'Yes. We review the existing code, fix bugs, close security gaps and add new features.'],
            ['Can I hire a dedicated PHP developer?', 'Yes. Our PHP developers are available full-time, part-time or on an hourly basis.'],
        ]],
    ],
    'works' => [
        ['ScanUrl', 'PHP', 'ScanURL.webp', 'https://scanurl.net/'],
    ],
])
@endsection
