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
        'titleEnd' => 'Development',
        'lead' => 'Dynamic, database-driven and high performance enterprise web systems.',
    ],
    'blocks' => [
        ['type' => 'text', 'title' => 'PHP Web Application Development Services', 'body' => [
            'BriskBrain Technologies is the best PHP development company in India known for building dynamic, database-driven and high performance enterprise web systems. With our expertise and experience, we have built online business applications, e-commerce systems, collaborative networking systems, content management systems or back-end systems for data management.',
            'We make the best use of agile methodologies and leverage a wide range of PHP frameworks and databases to build enterprise applications.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our expertise', 'title' => 'Our Expertise', 'items' => [
            'We make complete use of this open source scripting language to create lively web pages.',
            'We make use of the latest development methods in MySQL and PHP to design database driven custom Web Apps that can help your business grow.',
            'We provide turnkey solutions to satisfy your unique requirements. Our team of PHP experts has built several database driven applications along with custom PHP scripts.',
            'Our experts follow the proper documentation for every code and try to keep the codes simple as it proves to be time-saving.',
        ]],
    ],
    'works' => [
        ['ScanUrl', 'PHP', 'ScanURL.webp', 'https://scanurl.net/'],
    ],
])
@endsection
