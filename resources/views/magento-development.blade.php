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
        'titleEnd' => 'Development Company',
        'lead' => 'Fast, secure and conversion-focused Magento 2 stores, extensions and migrations from an experienced eCommerce team.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'Magento eCommerce Development Services', 'body' => [
            'BriskBrain Technologies is a <b>Magento development company</b> in Ahmedabad, India, helping online retailers build and grow their stores on Magento 2 (Adobe Commerce). We design, develop and optimise Magento stores for small, medium and large businesses, from a single storefront to complex multi-store and B2B setups.',
            'Our Magento developers handle everything from theme customisation and custom extensions to payment and shipping integrations, Magento 1 to Magento 2 migration and speed optimisation. You can work with us on a fixed-price project or hire our developers full-time, part-time or by the hour.',
        ]],
        ['type' => 'list', 'eyebrow' => 'Our services', 'title' => 'Our Magento Development Services', 'items' => [
            'Magento Store Development', 'Magento 2 Development', 'Custom Theme Design', 'Magento Extension Development',
            'Magento 1 to Magento 2 Migration', 'Magento Upgrades', 'Payment & Shipping Integration', 'Speed Optimization',
            'Multi-Store & B2B Setup', 'Maintenance & Support',
        ]],
        ['type' => 'features', 'eyebrow' => 'Why BriskBrain', 'title' => 'Why Choose BriskBrain for Magento Development', 'items' => [
            ['bi-cart-check', 'eCommerce Experience', 'We have built and maintained Magento stores across fashion, electronics, food, automotive and industrial products.'],
            ['bi-speedometer2', 'Performance First', 'Faster stores sell more. We optimise caching, images and code for quick page loads and smooth checkout.'],
            ['bi-puzzle', 'Custom Extensions', 'When an off-the-shelf extension does not fit, we build one that matches exactly how your business works.'],
            ['bi-headset', 'Reliable Support', 'Security patches, upgrades and fixes, handled quickly so your store keeps selling.'],
        ]],
        ['type' => 'faq', 'title' => 'Magento Development FAQs', 'items' => [
            ['How long does it take to build a Magento store?', 'A standard Magento 2 store usually takes 6 to 12 weeks, depending on design, product count and integrations. Custom B2B or multi-store projects take longer. We give you a clear timeline with your quote.'],
            ['Can you migrate my store from Magento 1 to Magento 2?', 'Yes. We migrate your products, customers, orders and settings to Magento 2, rebuild the theme and replace old extensions, keeping SEO rankings safe with proper redirects.'],
            ['Can you make my Magento store faster?', 'Yes. We audit your store and improve caching, images, code and server setup. Speed optimisation often improves both rankings and conversions.'],
            ['Do you develop custom Magento extensions?', 'Yes. We build custom Magento 2 extensions for features such as pricing rules, ERP and CRM integration, shipping logic and custom checkout steps.'],
        ]],
    ],
    'works' => [
        ['Royalwholesalecandy', 'Magento', 'royalwholesalecandy.webp', 'https://royalwholesalecandy.com/'],
        ['Shopdap', 'Magento', 'shopdap.webp', 'https://www.shopdap.com/'],
        ['Snaggletoothstudio', 'Magento', 'Snaggletoothstudio.webp', 'https://snaggletoothstudios.com/'],
        // ['Plasticblades and scraperite', 'CodeIgniter / Magento', 'plasticblades.webp', 'https://resellers.scraperite.com/plasticblades/'],
        ['Princetoncryo', 'Magento', 'PrincetonCryo.webp', 'https://princetoncryo.com/'],
        ['Fanous', 'Magento', 'Fanous.webp', 'https://fanous.com/'],
        ['Ledtronix', 'Magento', 'ledtronix.webp', 'https://ledtronix.co.za/'],
    ],
])
@endsection
