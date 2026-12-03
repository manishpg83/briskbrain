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
    'slug' => 'yii-yii2-development',
    'hero' => [
        'title' => '',
        'highlight' => 'Yii',
        'titleEnd' => 'Framework Development',
        'lead' => 'Custom Yii and Yii2 web applications, extensions and scalable enterprise portals built on a proven MVC architecture.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'Yii & Yii2 Development Services', 'body' => [
            'BriskBrain Technologies is a <b>Yii development company</b> in Ahmedabad, India, building high-performance web applications on the Yii and Yii2 PHP frameworks. Our developers have delivered review platforms, tracking systems and enterprise portals that handle large amounts of data and traffic.',
            'We build new Yii2 applications, add features to existing ones, and migrate older Yii 1.1 projects to Yii2. You can hire our Yii developers full-time, part-time or by the hour.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our Yii Development Services', 'items' => [
            'Custom Yii2 Web Development', 'Yii 1.1 to Yii2 Migration', 'Yii Extension & Module Development', 'REST API & Web Services',
            'Enterprise Portals', 'AJAX Widget Integration', 'Performance Optimization', 'Maintenance & Support',
        ]],
        ['type' => 'features', 'eyebrow' => 'Why Yii', 'title' => 'Why Choose Yii for Your Web Application', 'items' => [
            ['bi-diagram-3', 'MVC Architecture', 'A clean Model-View-Controller structure keeps large applications organised and easy to maintain.'],
            ['bi-puzzle', 'Highly Extensible', 'Almost every part of the framework can be extended or replaced to fit your needs.'],
            ['bi-lightning-charge', 'Rapid Development', 'Code generation for common features gets your application running quickly.'],
            ['bi-hdd-stack', 'Advanced Caching', 'Query, data and page caching keep page loads fast, even under heavy traffic.'],
            ['bi-database', 'Powerful Database Layer', 'Active Record and Query Builder make database work simpler and safer.'],
            ['bi-bug', 'Built for Testing', 'Codeception integration makes unit and functional testing straightforward.'],
            ['bi-shield-check', 'Strong Security', 'Built-in protection against SQL injection, XSS and CSRF attacks.'],
            ['bi-stars', 'Modern Tooling', 'Composer packages and modern PHP features for better quality and functionality.'],
        ]],
        ['type' => 'faq', 'title' => 'Yii Development FAQs', 'items' => [
            ['What is the difference between Yii and Yii2?', 'Yii2 is a complete rewrite of Yii 1.1, with better performance, modern PHP features and Composer support. All new projects should use Yii2.'],
            ['Can you migrate my Yii 1.1 application to Yii2?', 'Yes. We plan and carry out the migration in stages, rewriting code where needed and testing each part, so your application keeps running throughout.'],
            ['Is Yii good for large applications?', 'Yes. Yii’s caching, database layer and modular structure make it well suited to high-traffic, data-heavy applications and enterprise portals.'],
            ['Can I hire a dedicated Yii developer?', 'Yes. Our Yii developers are available full-time, part-time or on an hourly basis.'],
        ]],
    ],
    'works' => [
        // ['Trackie', 'Yii/Yii2', 'Trackie.webp', 'https://futuera.mytrackie.com/'],
        ['Crowdreviews', 'Yii/Yii2', 'Crowdreviews.webp', 'https://www.crowdreviews.com/'],
    ],
])
@endsection
