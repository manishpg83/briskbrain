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
    'slug' => 'magento-development',
    'hero' => [
        'title' => '',
        'highlight' => 'Magento',
        'titleEnd' => 'Ecommerce Development',
        'lead' => 'Expert Magento developers and designers delivering successful Magento web solutions.',
    ],
    'blocks' => [
        ['type' => 'text', 'title' => 'Magento Development Company', 'body' => [
            'BriskBrain is the best Magento Development Company India having expert Magento developers and designers. As a Magento Development service provider, we are expert in website design and e-commerce website development. We are the top rated company for Magento Development in India. Magento is an opensource eCommerce CMS for developing e-commerce websites. Magento is the most advanced eCommerce CMS platforms.',
            'We have a proven track record in delivering successful Magento Web solutions. We are having our development center in USA, UK, UAE, Netherland and Germany. Web Development India being the best Magento Development Company in India go the extra mile to understand your business requirements and give you the best solution.',
            'We have been working with Magento Platform for various small, medium or large projects/website. We are compatible to work full time, part time, hourly rate and even on a fixed cost project basis. We are very experienced to develop e-commerce website based on Magento Platform.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Magento Development Company India', 'items' => [
            'Magento Website Development', 'Magento 2.0 Development', 'E-commerce Website Development', 'Magento Upgrade to 2.0',
            'Magento Extension Development', 'PSD To Magento Development', 'Magento E-commerce Website Speed Optimization',
        ]],
    ],
    'works' => [
        ['Royalwholesalecandy', 'Magento', 'royalwholesalecandy.webp', 'https://royalwholesalecandy.com/'],
        ['Shopdap', 'Magento', 'shopdap.webp', 'https://www.shopdap.com/'],
        ['Snaggletoothstudio', 'Magento', 'Snaggletoothstudio.webp', 'https://snaggletoothstudios.com/'],
        ['Plasticblades and scraperite', 'CodeIgniter / Magento', 'plasticblades.webp', 'https://resellers.scraperite.com/plasticblades/'],
        ['Princetoncryo', 'Magento', 'PrincetonCryo.webp', 'https://princetoncryo.com/'],
        ['Fanous', 'Magento', 'Fanous.webp', 'https://fanous.com/'],
        ['Ledtronix', 'Magento', 'ledtronix.webp', 'https://ledtronix.co.za/'],
    ],
])
@endsection
