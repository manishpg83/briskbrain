@extends('layouts.app')
@section('content')
@section('title', $metaTitle)
@section('meta-description', $metaDescription)

@php
    $services = [
        ['icon' => 'bi-palette2', 'title' => 'Website Designing', 'text' => 'We create a virtual identity for your successful business. With years of experience in creating smart and trendy designs, we provide quality web design at affordable prices.'],
        ['icon' => 'bi-code-slash', 'title' => 'Web Development', 'text' => 'Our team of professionals has considerable experience ranging from simple websites to complex portals. To engage users to your website right from the first halt, we develop a high-impact website design.'],
        ['icon' => 'bi-phone', 'title' => 'Mobile App Developement', 'text' => 'We have a proven track record of creating an Android and iOS application for Bluetooth and Bluetooth low energy (BLE) devices. We build a smart application using iBeacon and Eddystone (UID, URI, TLM)'],
        ['icon' => 'bi-people', 'title' => 'Hire Resources', 'text' => 'Hire our expertise developer with a ton of experience in their respective domain in PHP technologies like Yii, Laravel, CodeIgniter, Magento, WordPress, Restful Secure APIs development and Third Party APIs development.'],
        ['icon' => 'bi-cpu', 'title' => 'Technical Skills & Expertise', 'text' => 'Our skills and expertise help us take up challenging projects and come out with flying colors. Our team is thoroughly versed with modern-day programming languages PHP Frameworks like Yii, CodeIgniter, Laravel and PHP OpenSouce CMS like Magento, WordPress and Open Cart.'],
        ['icon' => 'bi-cart3', 'title' => 'E-Commerce Solution', 'text' => 'Avail The Perfect E-commerce Solution For An Increased Conversion Rate. We develop E-commerce Website Design And Development As Per The Latest And Futuristic Trends.'],
    ];
@endphp

@include('frontend.partials.assets')

<div class="bb-home">

    @include('frontend.partials.page-hero', [
        'crumbs' => ['Home' => url('/'), 'Services' => null],
        'title' => 'We Craft Fine',
        'highlight' => 'Websites',
        'lead' => 'Your website is an instrument that takes your business to the next level and web development is the founding pillar on which your website is built!',
        'chips' => [
            ['bi-code-slash', 'Web Development'],
            ['bi-phone', 'Mobile Apps'],
            ['bi-palette2', 'Website Designing'],
            ['bi-cart3', 'E-Commerce'],
        ],
        'secondary' => ['label' => 'Technologies', 'url' => '#bb-tech', 'class' => 'scroll-link'],
    ])

    {{-- ================= WHAT WE OFFER ================= --}}
    <section class="bb-section bb-services bb-detail" id="bb-offer">
        <div class="container">
            <div class="bb-detail__block">
                <div class="bb-prose">
                    <div class="bb-prose__head" data-reveal="left">
                        <p class="bb-eyebrow">What we offer</p>
                        <h2>Turning great ideas into reality</h2>
                    </div>
                    <div class="bb-prose__body" data-reveal="right">
                        <p>BriskBrain Technologies a professional IT company offers Web development and mobile application
                            development services all over the world. Create high-performance architect using PHP. We are
                            providing services to make it any level of customization with secure platform provide. We
                            maintain MVC architecture in PHP.</p>
                        <p>Turning great ideas into reality with professional website development for reflecting your
                            business assets.</p>
                    </div>
                </div>
            </div>

            <div class="bb-detail__block">
                <ul class="bb-services__grid">
                    @foreach ($services as $i => $service)
                        <li class="bb-card" data-reveal style="--i:{{ $i }}">
                            <span class="bb-card__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                            <div class="bb-card__icon"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i></div>
                            <h3>{{ $service['title'] }}</h3>
                            <p>{{ $service['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= TECHNOLOGIES ================= --}}
    <section class="bb-section bb-expertise" id="bb-tech">
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">Technologies</p>
                <h2>Development Services We Specialise In</h2>
            </div>
            @include('frontend.partials.tech-cards')
        </div>
    </section>

    @include('frontend.partials.cta')
</div>
@endsection
