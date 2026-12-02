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
        'titleEnd' => 'Development',
        'lead' => 'Effective web design and web development services at affordable prices.',
    ],
    'blocks' => [
        ['type' => 'text', 'title' => 'WordPress Website Development Services', 'body' => [
            'BriskBrain Technologies is one of the leading <b>WordPress Website Development Company in Ahmedabad,</b> Gujarat, India. We provide effective web design and web development services at affordable prices.',
            'WordPress is an easy way to create your business website. In WordPress, we provide dynamic functionality for a product or category menu to easily add, delete and modify your content without IT developer.',
        ]],
        ['type' => 'text', 'eyebrow' => 'About WordPress', 'title' => 'We Introduce WordPress', 'body' => [
            '<b>WordPress</b> released in 2003, built on PHP and MySQL. It’s is free to use (Open source) for an easy way to create your website or blog. WordPress is fully content management and customizable powerful platform that grows with you. WordPress is the largest self-hosted blogging tool in the world, used on millions of websites and seen by tens of millions of people every day.',
        ]],
        ['type' => 'text', 'eyebrow' => 'Our achievement', 'title' => 'Our Achievement in WordPress plug-in', 'body' => [
            'BriskBrain Technologies professional WordPress development team develop the custom plug-in, <b>to convert a WordPress URL into .html URL,</b> You can easily convert a WordPress URL into .html URL. And SEO friendly URL.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Why WordPress', 'title' => 'Why you Choose WordPress Website Development?', 'items' => [
            'More option to choose your <b>website design</b> with eye-catching themes, also you can build custom- plugins.',
            'In WordPress, To Custom-made designs and templates for your requirement',
            'In WordPress to create Custom Plugins Development for your requirement',
            'In your website easy to publish your content',
            'Your website is work on any browser with full compliance or standards set by the W3C.',
            'Search Engine and SEO friendly',
            'To create any type of blog or website in WordPress like the business website, government website, magazine website, news website, and online community portal.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our expertise', 'title' => 'Our WordPress Development Expertise', 'items' => [
            'Theme integration in WordPress', 'WordPress Plugin Development', 'WordPress Customization', 'PSD to WordPress',
            'HTML to WordPress', 'PSD to HTML', 'Image to WordPress', 'WordPress with eCommerce', 'Payment Gateway Integration',
            'WooCommerce Development', 'And many more in WordPress…',
        ]],
    ],
    'works' => [
        ['Viscap', 'WordPress', 'viscap.webp', 'https://www.viscap-cs.com/'],
        ['Digialch', 'WordPress', 'digialch.webp', 'https://digialch.com/'],
        ['G4gift', 'WordPress', 'g4gift.webp', 'https://g4gift.in/'],
        ['webcado-kunden', 'WordPress', 'swiss.webp', 'https://webcado-kunden.de/'],
        ['Linksupply', 'WordPress', 'linksupply.webp', 'https://linksupply.ie/'],
        ['Maximumpaidsurveys', 'WordPress', 'Maximumpaidsurveys.webp', 'https://maximumpaidsurveys.com/'],
        ['Eaprincipals', 'WordPress', 'Eaprincipals.webp', 'https://eaprincipals.com/'],
        ['Custom Plugin Frontend', 'WordPress', 'cutom_plugin_frontend.webp', null],
        ['Custom Plugin Backend', 'WordPress', 'cutom_plugin_backend.webp', null],
        ['Robert Roth', 'WordPress', 'robert_roth.webp', null],
    ],
])
@endsection
