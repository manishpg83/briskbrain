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
        'titleEnd' => 'Framework Development',
        'lead' => 'Immaculate, quick and secure web application development services across the globe.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Why BriskBrain', 'title' => 'Why Choose BriskBrain for Codeigniter Development?', 'body' => [
            'BriskBrain Technologies is known as the prestigious CodeIgniter development company in India. We have a name in providing immaculate, quick and secure web application development services across the globe. There is a team of highly talented CodeIgniter developers with upto 8 years of experience who have created a number of dynamic, visually attractive and feature rich web and enterprise applications.',
            'BriskBrain Technologies provide CodeIgniter development service across the globe. You can hire CodeIgniter developer from BriskBrain on full time, part time or hourly basis for your web application based project. We have served clients in more than 10 countries and have never failed in giving on time delivery with 100% clients satisfaction.',
            'We are accessible via nearly every source on the Internet 24/7, including Email, phone and IM so clients can connect our team at their comfortable time and it improves the productivity and reduces the complexity of projects. To contact our support and CodeIgniter development team or to discuss our services, please contact us at <a href="mailto:contact@briskbraintech.com" class="siteurl" target="_blank">contact@briskbraintech.com</a>.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Features', 'title' => 'Important Features Of Codeigniter Development Framework', 'items' => [
            'Open Source', 'Light weight', 'Modular codebase', 'Customization ready admin interface', 'Robust and scalable',
            'Easy programming without restrictive rules of coding', 'Role-based access control for user management',
            'UI based module builder', 'XSS filtering and security', 'Easy to debug', 'Search engine friendly URLs', 'XML-RPC library',
        ]],
    ],
    'works' => [
        ['Fornebu Pizza', 'CodeIgniter', 'fornebu-pizza.webp', 'https://fornebu.pizza/'],
        ['Vocalegalglobal', 'CodeIgniter', 'Vocalegalglobal.webp', 'https://www.vocalegalglobal.com/'],
        ['Plasticblades and scraperite', 'CodeIgniter / Magento', 'plasticblades.webp', 'https://resellers.scraperite.com/plasticblades/'],
    ],
])
@endsection
