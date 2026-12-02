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
        'titleEnd' => 'Framework Development',
        'lead' => 'Superior, feature-rich applications with the balanced qualities of exceptional ease and robust features.',
    ],
    'blocks' => [
        ['type' => 'list', 'eyebrow' => 'Why BriskBrain', 'title' => 'Reasons To Choose BriskBrain As a Laravel Development Company', 'items' => [
            'Hiring our team clearly means you are employing a full proof blend of technology, dedication, and expertise.',
            'Our pricing might not be the best but is surely competitive enough to astonish you through the quality we deliver',
            'Our in-house development and support teams are always ready to help you, and hence you won’t feel stuck dealing with technical issues, bugs, or errors encountered.',
        ]],
        ['type' => 'text', 'title' => 'Laravel Development', 'body' => [
            'With the help of <b>Laravel PHP framework,</b> we have been able to deliver superior feature rich applications having balanced qualities of exceptional ease and robust features. If you are looking for an agile Laravel Development Company, look no further than us. We deliver sophisticated business solutions taking less processing time, increasing efficiency, and deliver quality output.',
            'Laravel has always helped us to achieve rich applications, built within a stipulated time frame, benefitting us to deal with a highly manageable Laravel code. Our acute Laravel developers are ready to implement your complex ideas, converting them to an unimaginable reality, regardless of the complexities involved.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our Range Of Laravel Development Services Includes', 'items' => [
            'Customized Web Development', 'Template Design', 'Extension Development', 'Module Development',
            'SaaS Application Development', 'Enterprise Applications', 'Application Re-engineering & Migration',
            'Restful Apps Development', 'Customization & Integration', 'Mobile Application Development',
        ]],
    ],
    'works' => [
        ['Deliverywale', 'Laravel', 'deliverywale.webp', 'https://deliverywale.co.in/'],
        ['Khello', 'Laravel', 'khello.webp', 'https://khello.com.au/'],
        ['Celergen Swiss', 'Laravel', 'celergen.webp', 'https://celergenswiss.com/'],
        ['Swiss Caviarlieri', 'Laravel', 'caviarlieri.webp', 'http://51.21.188.137/'],
        ['Klotho', 'Laravel', 'klotho.webp', 'http://13.61.248.76/'],
        ['Clickwik', 'Laravel', 'clickwik.webp', 'https://clickwik.in/'],
        ['Nchealthhub', 'Laravel', 'nclhealth.webp', 'https://www.nchealthhub.com/'],
        ['Asset Tracking Management', 'Laravel', 'Assets-Management.webp', null],
    ],
])
@endsection
