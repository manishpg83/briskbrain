@extends('layouts.app')

@section('content')
@section('title', $metaTitle)
@section('meta-description', $metaDescription)
@section('meta-keywords', $metaKeywords)

@section('og-locale', $ogLocale ?? 'en_US')
@section('og-type', $ogType ?? 'website')
@section('og-site-name', $ogSiteName ?? 'BriskBrain')
@section('og-url', $ogUrl ?? url()->current())
@section('og-title', $ogTitle ?? $metaTitle)
@section('og-description', $ogDescription ?? $metaDescription)

@php
    $services = [
        ['icon' => 'bi-palette2', 'title' => 'Website Design', 'text' => 'Responsive, modern websites that reflect your brand and turn visitors into customers. With 14 years of web design experience, we deliver quality design at affordable prices.'],
        ['icon' => 'bi-code-slash', 'title' => 'Web Development', 'text' => 'From business websites to complex web portals and SaaS applications, we build fast, secure and scalable solutions using Laravel, PHP and Python.'],
        ['icon' => 'bi-phone', 'title' => 'Mobile App Development', 'text' => 'Native and cross-platform Android and iOS apps, with a proven track record in Bluetooth and Bluetooth Low Energy (BLE) apps using iBeacon and Eddystone (UID, URI, TLM).'],
        ['icon' => 'bi-people', 'title' => 'Hire Dedicated Developers', 'text' => 'Hire experienced Laravel, WordPress, Magento, CodeIgniter and Yii developers on a full-time, part-time or hourly basis, including secure REST API development and third-party API integration.'],
        ['icon' => 'bi-cpu', 'title' => 'Technical Expertise', 'text' => 'Our team works with modern PHP frameworks such as Laravel, CodeIgniter and Yii, and open-source platforms such as WordPress, Magento, OpenCart and Shopify, to deliver complex projects on time.'],
        ['icon' => 'bi-cart3', 'title' => 'eCommerce Development', 'text' => 'Conversion-focused online stores built on Magento, Shopify and WooCommerce, with secure payment gateways, fast checkout and easy store management.'],
    ];

    $expertise = [
        ['percent' => 100, 'title' => 'Laravel Development'],
        ['percent' => 98, 'title' => 'Magento Development'],
        ['percent' => 100, 'title' => 'Codeigniter Development'],
        ['percent' => 97, 'title' => 'WordPress Development'],
        ['percent' => 100, 'title' => 'Custom PHP Development'],
        ['percent' => 96, 'title' => 'Yii/Yii2 Development'],
    ];

    $clients = [
        ['file' => 'trackie.png', 'alt' => 'trackie'],
        ['file' => 'viscap.png', 'alt' => 'viscap'],
        ['file' => 'nchealthhub.png', 'alt' => 'nchealthhub'],
        ['file' => 'linksupply.png', 'alt' => 'linksupply'],
        ['file' => 'clikwik.png', 'alt' => 'clikwik'],
        ['file' => 'scraperite.png', 'alt' => 'scraperite'],
        ['file' => 'ohtel.png', 'alt' => 'ohtel'],
        ['file' => 'led.png', 'alt' => 'shopdap'],
        ['file' => 'drweiss.png', 'alt' => 'drwiess'],
        ['file' => 'logo_black.png', 'alt' => 'logo_black'],
    ];

    $testimonials = [
        ['img' => 'profile.png', 'alt' => 'profile', 'name' => 'Andre Forde', 'country' => 'USA', 'text' => '“5 out of 5 stars. Always responsive and professional.”'],
        ['img' => 'profile_logo_22073579.jpg', 'alt' => 'profile_logo', 'name' => 'Testunity', 'country' => 'USA', 'text' => '“BriskBrain is too good in understanding the requirement. His technical skill is awesome. Want to hire you again.”'],
        ['img' => 'profile.png', 'alt' => 'profile', 'name' => 'Mchibly', 'country' => 'Brazil', 'text' => '“briskbrain is a very good professional.. I recommend “'],
        ['img' => 'profile_logo_26535677.jpg', 'alt' => 'profile_logo', 'name' => 'Vijay Ranganathapura', 'country' => 'India', 'text' => '“Nice person. Was up to speed quickly and delivered the results on time.”'],
        ['img' => 'profile.png', 'alt' => 'profile', 'name' => 'Marlon M.', 'country' => 'United States', 'text' => '“Great developer and easy to work with. Very fast resolution as well. I recommend this developer and will do other task with him since he is honest to work with!“'],
        ['img' => 'profile.png', 'alt' => 'profile', 'name' => 'Hazim N.', 'country' => 'Malaysia', 'text' => '“It was pleasant to work with Manish, communications were clear and work was delivered on time.“'],
        ['img' => 'profile_logo_15562219.jpg', 'alt' => 'profile_logo', 'name' => 'Leetdave', 'country' => 'Philippines', 'text' => '“Very Professional =)”'],
        ['img' => 'profile_logo_24696770.jpg', 'alt' => 'profile_logo', 'name' => 'Acheros', 'country' => 'Germany', 'text' => '“A needed someone who was able to do something very specific and he was just the right man to do that.”'],
        ['img' => 'profile_logo_19399235.jpg', 'alt' => 'profile_logo', 'name' => 'Boogieyourmind', 'country' => 'Australia', 'text' => '“Thanks so much. truely great work. will book you again.”'],
        ['img' => 'profile_logo_7214273.jpg', 'alt' => 'profile_logo', 'name' => 'Pal Sidhu', 'country' => 'Australia', 'text' => '“Initially had confusions understanding our project, but through constant communication and trials he finally got it right, we had to spend a lot of time to make him understand but we are happy with the outcome. Will hire again, when he finally understands it all.”'],
        ['img' => 'review-.jpeg', 'alt' => 'review', 'name' => 'Marc S.', 'country' => 'United States', 'text' => '“Awesome job, kept cool head with the few bugs that the project developed. Worked clean code, professional look.”'],
    ];

    $history = [
        ['icon' => 'bi-journal-check', 'num' => 70, 'plus' => false, 'label' => 'Upwork Projects Completed'],
        ['icon' => 'bi-hourglass-split', 'num' => 2000, 'plus' => true, 'label' => 'Hours Worked on Upwork'],
        ['icon' => 'bi-bar-chart-line', 'num' => 150, 'plus' => true, 'label' => 'Total Projects'],
        ['icon' => 'bi-person-badge', 'num' => 14, 'plus' => false, 'label' => 'Years Of Experience'],
    ];

    $portfolio = [
        ['title' => 'Celergen Swiss', 'tech' => 'Laravel', 'img' => 'celergen.webp', 'alt' => 'Celergen Swiss', 'url' => 'https://celergenswiss.com/', 'expand' => 'Expand Celergen Swiss project image', 'visit' => 'Visit Celergen Swiss website'],
        ['title' => 'myk-go', 'tech' => 'Shopify', 'img' => 'myk-go.webp', 'alt' => 'myk-go', 'url' => 'https://myk-go.com/', 'expand' => 'Expand myk-go project image', 'visit' => 'Visit myk-go website'],
        ['title' => 'Newhom', 'tech' => 'Python', 'img' => 'newhome.webp', 'alt' => 'Newhom', 'url' => 'https://newhom.in/', 'expand' => 'Expand Newhom project image', 'visit' => 'Visit Newhom website'],
    ];
@endphp

<script>document.documentElement.classList.add('bb-js', 'bb-page');</script>
<link rel="stylesheet" href="{{ asset('assets/frontend/css/home.css') }}?v={{ @filemtime(public_path('assets/frontend/css/home.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/landing.css') }}?v={{ @filemtime(public_path('assets/frontend/css/landing.css')) }}">

{{-- Shared gradient used by every expertise ring --}}
<svg width="0" height="0" class="bb-svg-defs" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="bbRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#e57200" />
            <stop offset="55%" stop-color="#ee7d0a" />
            <stop offset="100%" stop-color="#f68712" />
        </linearGradient>
    </defs>
</svg>

<div class="bb-home bb-landing">

    {{-- ================= HERO ================= --}}
    <section class="bb-hero bb-lhero" id="bb-hero">
        <div class="bb-lhero__bg" aria-hidden="true">
            <canvas class="bb-lhero__particles" data-particles></canvas>
            <span class="bb-shape bb-shape--arrow" data-depth="0.18">
                <svg viewBox="0 0 220 200"><path d="M40 60 L70 10 L84 46 C150 40 205 95 206 186 L170 186 C168 120 135 82 92 80 L100 116 Z" /></svg>
            </span>
            <span class="bb-shape bb-shape--ring" data-depth="0.35"></span>
            <span class="bb-shape bb-shape--dots" data-depth="0.12"><i></i><i></i><i></i></span>
            <span class="bb-shape bb-shape--wave" data-depth="0.26">
                <svg viewBox="0 0 260 90"><path d="M4 60 C40 10 70 10 96 50 S150 92 180 48 S232 8 256 30" /><path d="M4 74 C40 30 74 28 100 64 S154 100 184 64 S234 26 256 44" /></svg>
            </span>
            <span class="bb-shape bb-shape--bars" data-depth="0.22"><i></i><i></i><i></i><i></i><i></i></span>
            <span class="bb-shape bb-shape--plus bb-shape--plus-a" data-depth="0.45"></span>
            <span class="bb-shape bb-shape--plus bb-shape--plus-b" data-depth="0.3"></span>
        </div>

        <div class="container bb-hero__inner">
            <div class="bb-hero__copy">
                <p class="bb-eyebrow bb-hero__item" style="--d:0">
                    <span>Website Designing</span><i aria-hidden="true"></i><span>Web Development</span><i aria-hidden="true"></i><span>Mobile Apps</span>
                </p>
                <h1 class="bb-hero__title bb-hero__item" style="--d:1">
                    Web Design &amp; <span class="bb-grad-text">Development Company</span>
                </h1>
                <p class="bb-hero__lead bb-hero__item" style="--d:2">
                    BriskBrain Technologies builds fast, secure and scalable websites, eCommerce stores and mobile apps
                    for startups and businesses worldwide. With 14 years of experience and 150+ projects delivered in
                    Laravel, WordPress, Magento, Shopify and Python, we turn your ideas into products that perform.
                </p>
                <div class="bb-hero__actions bb-hero__item" style="--d:3">
                    <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--primary">
                        Get a Free Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url('portfolio') }}" class="bb-btn bb-btn--ghost">
                        View Our Work <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="bb-hero__proof bb-hero__item" style="--d:4">
                    <div class="bb-avatars" aria-hidden="true">
                        <img src="{{ asset('assets/frontend/img/profile_logo_22073579.jpg') }}" alt="" width="40" height="40">
                        <img src="{{ asset('assets/frontend/img/profile_logo_26535677.jpg') }}" alt="" width="40" height="40">
                        <img src="{{ asset('assets/frontend/img/profile_logo_24696770.jpg') }}" alt="" width="40" height="40">
                        <img src="{{ asset('assets/frontend/img/profile_logo_19399235.jpg') }}" alt="" width="40" height="40">
                    </div>
                    <p><strong>Trusted by clients worldwide</strong><span>USA · Germany · Australia · India &amp; more</span></p>
                </div>
            </div>

            <div class="bb-hero__visual bb-hero__item" style="--d:2">
                <div class="bb-hero__parallax" data-parallax>
                    <span class="bb-lhero__blob" aria-hidden="true"></span>
                    <span class="bb-lhero__ring" aria-hidden="true"><i></i></span>

                    <div class="bb-stage" data-stage>
                        <div class="bb-stage__slides">
                            <figure class="bb-slide is-active" data-eyebrow="Strategic Digital Solutions" data-title="Web Development">
                                <img src="{{ asset('assets/frontend/img/web_vector.webp') }}" alt="Custom web development services by BriskBrain Technologies"
                                    fetchpriority="high" width="674" height="593">
                            </figure>
                            <figure class="bb-slide bb-slide--stack" data-eyebrow="Widely Used" data-title="Niche Technologies">
                                <img src="{{ asset('assets/frontend/img/niche_vecor2.webp') }}" alt="Web technologies we work with" width="874" height="121" decoding="async">
                                <img src="{{ asset('assets/frontend/img/niche_vecor4_1.webp') }}" alt="Frameworks and CMS platforms we develop on" width="597" height="122" decoding="async">
                                <img src="{{ asset('assets/frontend/img/niche_vector1.webp') }}" alt="Programming languages and tools we use" width="887" height="167" decoding="async">
                            </figure>
                            <figure class="bb-slide" data-eyebrow="Other Areas of Expertise" data-title="More Technologies">
                                <img src="{{ asset('assets/frontend/img/service_vector.webp') }}" alt="Other web and app development services" width="875" height="557" decoding="async">
                            </figure>
                        </div>
                        <div class="bb-stage__footer">
                            <div class="bb-stage__caption" aria-live="polite">
                                <span data-caption-eyebrow>Strategic Digital Solutions</span>
                                <strong data-caption-title>Web Development</strong>
                            </div>
                            <div class="bb-stage__pager" role="group" aria-label="Hero slides">
                                <button type="button" class="is-active" aria-label="Show Web Development"><span></span></button>
                                <button type="button" aria-label="Show Niche Technologies"><span></span></button>
                                <button type="button" aria-label="Show More Technologies"><span></span></button>
                            </div>
                        </div>
                    </div>

                    <div class="bb-chip bb-chip--1" aria-hidden="true"><i class="bi bi-code-slash"></i>Web Development</div>
                    <div class="bb-chip bb-chip--2" aria-hidden="true"><i class="bi bi-phone"></i>Mobile App</div>
                    <div class="bb-chip bb-chip--3" aria-hidden="true"><i class="bi bi-cart3"></i>E-Commerce</div>
                </div>
            </div>
        </div>

        <a href="#bb-history" class="bb-lhero__scroll" aria-label="Scroll to our work history"><span></span></a>
    </section>

    {{-- ================= WORK HISTORY (process strip; counterUp via .counter) ================= --}}
    <section class="bb-process" id="bb-history">
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">Track record</p>
                <h2>Proven Track Record</h2>
            </div>
            <div class="bb-process__wrap">
                <span class="bb-process__line" data-reveal="draw" aria-hidden="true"></span>
                <ul class="bb-process__list">
                    @foreach ($history as $i => $item)
                        <li class="bb-step" data-reveal style="--i:{{ $i }}">
                            <span class="bb-step__icon">
                                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                <em class="bb-step__no" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</em>
                            </span>
                            <div class="bb-step__num"><span class="counter" data-num="{{ $item['num'] }}">{{ $item['num'] }}</span>@if ($item['plus'])<span>+</span>@endif</div>
                            <span class="bb-step__label">{{ $item['label'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= SERVICES / SKILLS ================= --}}
    <section class="bb-section bb-services" id="bb-skills">
        <div class="bb-services__bg" aria-hidden="true">
            <span class="bb-shape bb-shape--arrow"><svg viewBox="0 0 220 200"><path d="M40 60 L70 10 L84 46 C150 40 205 95 206 186 L170 186 C168 120 135 82 92 80 L100 116 Z" /></svg></span>
            <span class="bb-shape bb-shape--bars"><i></i><i></i><i></i><i></i><i></i></span>
            <span class="bb-shape bb-shape--ring"></span>
        </div>
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">What we do</p>
                <h2>Our Web Development Services</h2>
            </div>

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

            <div class="bb-services__more" data-reveal>
                <a href="{{ url('services') }}" class="bb-btn bb-btn--primary">View all services <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    {{-- ================= ABOUT ================= --}}
    <section class="bb-section bb-about" id="bb-about">
        <div class="container bb-about__inner">
            <div class="bb-about__media" data-reveal="left">
                <span class="bb-about__shape" aria-hidden="true"></span>
                <figure class="bb-about__img">
                    <img src="{{ asset('assets/frontend/img/about-briskbraintech-business.webp') }}"
                        alt="BriskBrain Technologies team working on web development projects" width="740" height="493" loading="lazy">
                </figure>
                <div class="bb-badge bb-badge--a">
                    <span class="bb-badge__icon"><i class="bi bi-award" aria-hidden="true"></i></span>
                    <p><strong>14</strong>Years Of Experience</p>
                </div>
                <div class="bb-badge bb-badge--b">
                    <span class="bb-badge__icon"><i class="bi bi-rocket-takeoff" aria-hidden="true"></i></span>
                    <p><strong>150+</strong>Total Projects</p>
                </div>
            </div>

            <div class="bb-about__copy" data-reveal="right">
                <p class="bb-eyebrow">About BriskBrain</p>
                <h2>Your Trusted Partner for Website &amp; Mobile App Development</h2>
                <p>We bring enterprise-quality web development and IT consulting to startups and small businesses,
                    at a price that makes sense. No more choosing between quality and budget.</p>
                <p>Whether you are launching a new product or scaling an existing platform, our expert team focuses on
                    quality, clear communication and fast time to market to bring your vision to life.</p>
                <a href="{{ url('about') }}" class="bb-btn bb-btn--primary" aria-label="Learn more about our development services">
                    Learn More <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= CORE EXPERTISE ================= --}}
    <section class="bb-section bb-expertise" id="bb-expertise">
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">Our expertise</p>
                <h2>Technologies We Master</h2>
            </div>
            <ul class="bb-expertise__grid">
                @foreach ($expertise as $i => $skill)
                    <li class="bb-skill" data-reveal style="--i:{{ $i }}; --p:{{ $skill['percent'] }}">
                        <div class="bb-ring">
                            <svg viewBox="0 0 120 120" aria-hidden="true" focusable="false">
                                <circle class="bb-ring__track" cx="60" cy="60" r="52" />
                                <circle class="bb-ring__bar" cx="60" cy="60" r="52" />
                            </svg>
                            <span class="bb-ring__value" data-count="{{ $skill['percent'] }}">{{ $skill['percent'] }}%</span>
                        </div>
                        <p class="bb-skill__title">{{ $skill['title'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ================= CLIENTS ================= --}}
    <section class="bb-section bb-clients" id="bb-clients">
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">Trusted by</p>
                <h2>Brands That Trust Us</h2>
            </div>
        </div>
        <div class="bb-marquee" data-reveal>
            <div class="bb-marquee__track">
                @foreach ([false, true] as $isClone)
                    <ul class="bb-marquee__group" @if ($isClone) aria-hidden="true" @endif>
                        @foreach ($clients as $client)
                            <li class="bb-logo">
                                <img src="{{ asset('assets/frontend/img/clients/' . $client['file']) }}"
                                    alt="{{ $isClone ? '' : $client['alt'] }}" width="120" height="60" loading="lazy">
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= TESTIMONIALS (Owl carousel via .carousel1) ================= --}}
    <section class="bb-section bb-testimonials client-speak carousel1" id="bb-testimonials">
        <span class="bb-testimonials__deco bb-testimonials__deco--l" aria-hidden="true"></span>
        <span class="bb-testimonials__deco bb-testimonials__deco--r" aria-hidden="true"></span>
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">Testimonials</p>
                <h2>Client Reviews &amp; Testimonials</h2>
            </div>
            <div data-reveal>
                <ul class="bb-quotes owl-carousel">
                    @foreach ($testimonials as $t)
                        <li class="bb-quote">
                            <span class="bb-quote__avatar">
                                <img src="{{ asset('assets/frontend/img/' . $t['img']) }}" class="rounded-circle"
                                    alt="{{ $t['alt'] }}" width="80" height="80" loading="lazy">
                            </span>
                            <span class="bb-quote__mark" aria-hidden="true"><i class="bi bi-quote"></i></span>
                            <p class="bb-quote__text">{{ $t['text'] }}</p>
                            <div class="bb-quote__author">
                                <h3>{{ $t['name'] }}</h3>
                                <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $t['country'] }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= PORTFOLIO ================= --}}
    <section class="bb-section bb-portfolio" id="bb-portfolio">
        <div class="container">
            <div class="bb-head bb-head--split" data-reveal>
                <div>
                    <p class="bb-eyebrow">Our portfolio</p>
                    <h2>Our Recent Projects</h2>
                </div>
                <a href="{{ url('portfolio') }}" class="bb-link" aria-label="View our full portfolio of projects">View All Projects <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="bb-showcase" data-showcase data-reveal>
                <div class="bb-showcase__tabs" role="tablist" aria-label="Portfolio projects">
                    @foreach ($portfolio as $i => $item)
                        <button type="button" role="tab" class="bb-showcase__tab{{ $i === 0 ? ' is-active' : '' }}"
                            id="bb-work-tab-{{ $i }}" aria-controls="bb-work-panel-{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? 0 : -1 }}">
                            <span class="bb-showcase__idx" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                            <span class="bb-showcase__name">
                                <strong>{{ $item['title'] }}</strong>
                                <em>{{ $item['tech'] }}</em>
                            </span>
                            <span class="bb-showcase__bar" aria-hidden="true"><span></span></span>
                        </button>
                    @endforeach
                </div>

                <div class="bb-showcase__panels">
                    @foreach ($portfolio as $i => $item)
                        <div class="bb-showcase__panel{{ $i === 0 ? ' is-active' : '' }}" role="tabpanel"
                            id="bb-work-panel-{{ $i }}" aria-labelledby="bb-work-tab-{{ $i }}">
                            <img src="{{ asset('assets/frontend/img/portfoliyo/' . $item['img']) }}" alt="{{ $item['title'] }} – {{ $item['tech'] }} project by BriskBrain Technologies"
                                width="1281" height="620" loading="lazy">
                            <div class="bb-showcase__meta">
                                <div>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['tech'] }}</p>
                                </div>
                                <div class="bb-showcase__actions">
                                    <a class="galleryItem bb-showcase__btn" href="{{ asset('assets/frontend/img/portfoliyo/' . $item['img']) }}"
                                        aria-label="{{ $item['expand'] }}"><i class="bi bi-arrows-angle-expand" aria-hidden="true"></i></a>
                                    <a class="bb-showcase__btn" href="{{ $item['url'] }}" target="_blank"
                                        aria-label="{{ $item['visit'] }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bb-portfolio__more" data-reveal>
                <a href="{{ url('portfolio') }}" class="bb-btn bb-btn--ghost" aria-label="View our full portfolio of projects">
                    Full Portfolio <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="bb-cta">
        <div class="container">
            <div class="bb-cta__panel" data-reveal>
                <svg class="bb-cta__waves" viewBox="0 0 2880 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                    <path d="M0 60 C240 0 480 0 720 60 C960 120 1200 120 1440 60 C1680 0 1920 0 2160 60 C2400 120 2640 120 2880 60 V120 H0 Z" />
                    <path d="M0 60 C240 0 480 0 720 60 C960 120 1200 120 1440 60 C1680 0 1920 0 2160 60 C2400 120 2640 120 2880 60 V120 H0 Z" />
                    <path d="M0 60 C240 0 480 0 720 60 C960 120 1200 120 1440 60 C1680 0 1920 0 2160 60 C2400 120 2640 120 2880 60 V120 H0 Z" />
                </svg>
                <div>
                    <h2>Have a project in mind? Let's build it together.</h2>
                    <p>Tell us about your idea and get a free consultation and quote.</p>
                </div>
                <div class="bb-cta__actions">
                    <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--light">
                        Get a Free Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url('contact') }}" class="bb-btn bb-btn--outline-light">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="{{ asset('assets/frontend/js/home.js') }}?v={{ @filemtime(public_path('assets/frontend/js/home.js')) }}" defer></script>
<script src="{{ asset('assets/frontend/js/landing.js') }}?v={{ @filemtime(public_path('assets/frontend/js/landing.js')) }}" defer></script>
@endsection
