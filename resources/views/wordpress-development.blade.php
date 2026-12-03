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
    'slug' => 'wordpress-development',
    'hero' => [
        'title' => '',
        'highlight' => 'WordPress',
        'titleEnd' => 'Development Company',
        'lead' => 'Custom WordPress websites, themes, plugins and WooCommerce stores that are fast, secure and easy for your team to manage.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'WordPress Website Development Services', 'body' => [
            'BriskBrain Technologies is a <b>WordPress development company</b> in Ahmedabad, India, building professional websites for businesses, startups and agencies worldwide. We create custom themes, plugins and WooCommerce stores that look great, load fast and are easy to update without a developer.',
            'Whether you need a new business website, a redesign, a custom plugin or help with an existing site, our WordPress developers handle design, development, SEO-friendly setup and ongoing maintenance, at prices that suit small businesses.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our WordPress Development Services', 'items' => [
            'Custom WordPress Websites', 'Custom Theme Development', 'WordPress Plugin Development', 'WooCommerce Development',
            'Figma / PSD to WordPress', 'HTML to WordPress', 'Payment Gateway Integration', 'Website Redesign',
            'Speed & Security Optimization', 'Maintenance & Support',
        ]],
        ['type' => 'features', 'eyebrow' => 'Why BriskBrain', 'title' => 'Why Choose BriskBrain for WordPress Development', 'items' => [
            ['bi-palette2', 'Custom Design', 'Unique, responsive designs built for your brand, not a generic theme with your logo on it.'],
            ['bi-pencil-square', 'Easy to Manage', 'Update pages, products and blog posts yourself, without touching code.'],
            ['bi-search', 'SEO-Friendly Setup', 'Clean code, fast pages and proper structure, so your site is ready to rank on Google.'],
            ['bi-plug', 'Custom Plugins', 'From small tweaks to complex features, we build plugins that do exactly what you need.'],
        ]],
        ['type' => 'faq', 'title' => 'WordPress Development FAQs', 'items' => [
            ['How much does a WordPress website cost?', 'The cost depends on the number of pages, design and features such as WooCommerce or custom plugins. Tell us what you need and we will send a free quote.'],
            ['Can I update the website myself after launch?', 'Yes. We build every site so you can edit text, images, pages and blog posts from the WordPress dashboard, and we show you how.'],
            ['Can you build a custom WordPress plugin?', 'Yes. We develop custom plugins for booking systems, custom forms, third-party integrations, SEO-friendly URL handling and much more.'],
            ['Can you fix or speed up my existing WordPress site?', 'Yes. We fix errors, remove security issues, update themes and plugins, and optimise speed for better rankings and user experience.'],
        ]],
    ],
    'works' => [
        // ['Viscap', 'WordPress', 'viscap.webp', 'https://www.viscap-cs.com/'],
        ['Digialch', 'WordPress', 'digialch.webp', 'https://digialch.com/'],
        ['G4gift', 'WordPress', 'g4gift.webp', 'https://g4gift.in/'],
        // ['webcado-kunden', 'WordPress', 'swiss.webp', 'https://webcado-kunden.de/'],
        ['Linksupply', 'WordPress', 'linksupply.webp', 'https://linksupply.ie/'],
        // ['Maximumpaidsurveys', 'WordPress', 'Maximumpaidsurveys.webp', 'https://maximumpaidsurveys.com/'],
        ['Eaprincipals', 'WordPress', 'Eaprincipals.webp', 'https://eaprincipals.com/'],
        ['Custom Plugin Frontend', 'WordPress', 'cutom_plugin_frontend.webp', null],
        ['Custom Plugin Backend', 'WordPress', 'cutom_plugin_backend.webp', null],
        ['Robert Roth', 'WordPress', 'robert_roth.webp', null],
    ],
])
@endsection
