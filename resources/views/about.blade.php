@extends('layouts.app')
@section('content')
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

@php
    $values = [
        ['icon' => 'bi-lightbulb', 'title' => 'Business Solutions', 'text' => 'You and your clients will love the clean and simple design as well as broad spectrum functionality of BriskBrain'],
        ['icon' => 'bi-code-slash', 'title' => 'Web Development', 'text' => 'You and your clients will love the clean and simple design as well as broad spectrum functionality of BriskBrain'],
        ['icon' => 'bi-headset', 'title' => 'Top Notch Support', 'text' => 'You and your clients will love the clean and simple design as well as broad spectrum functionality of BriskBrain'],
    ];

    $skills = [
        ['percent' => 86, 'title' => 'Graphic Design'],
        ['percent' => 92, 'title' => 'Web Development'],
        ['percent' => 78, 'title' => 'Mobile Applications'],
    ];
@endphp

<script>document.documentElement.classList.add('bb-js', 'bb-page');</script>
<link rel="stylesheet" href="{{ asset('assets/frontend/css/home.css') }}?v={{ @filemtime(public_path('assets/frontend/css/home.css')) }}">

{{-- Shared gradient used by every skill ring --}}
<svg width="0" height="0" class="bb-svg-defs" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="bbRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#e57200" />
            <stop offset="55%" stop-color="#ee7d0a" />
            <stop offset="100%" stop-color="#f68712" />
        </linearGradient>
    </defs>
</svg>

<div class="bb-home">

    {{-- ================= PAGE HERO ================= --}}
    <section class="bb-pagehero" id="bb-hero">
        <div class="bb-hero__bg" aria-hidden="true">
            <span class="bb-blob bb-blob--a"></span>
            <span class="bb-blob bb-blob--b"></span>
            <span class="bb-blob bb-blob--c"></span>
            <span class="bb-hero__grid"></span>
            <span class="bb-pagehero__ring bb-pagehero__ring--l"></span>
            <span class="bb-pagehero__ring bb-pagehero__ring--r"></span>
        </div>

        <div class="container bb-pagehero__deco" aria-hidden="true">
            <div class="bb-chip bb-pagehero__chip bb-pagehero__chip--1"><i class="bi bi-code-slash"></i>Web Development</div>
            <div class="bb-chip bb-chip--2 bb-pagehero__chip bb-pagehero__chip--2"><i class="bi bi-phone"></i>Mobile Apps</div>
            <div class="bb-chip bb-chip--3 bb-pagehero__chip bb-pagehero__chip--3"><i class="bi bi-palette2"></i>Website Designing</div>
            <div class="bb-chip bb-pagehero__chip bb-pagehero__chip--4"><i class="bi bi-cart3"></i>E-Commerce</div>
        </div>

        <div class="container bb-pagehero__inner">
            <nav class="bb-crumbs bb-hero__item" style="--d:0" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span aria-current="page">About Us</span>
            </nav>
            <h1 class="bb-pagehero__title bb-hero__item" style="--d:1">
                About <span class="bb-grad-text">BriskBrain</span>
            </h1>
            <p class="bb-pagehero__lead bb-hero__item" style="--d:2">
                High-End and Cost-Effective Website Development Service to Success Your Business
            </p>
            <div class="bb-hero__actions bb-pagehero__actions bb-hero__item" style="--d:3">
                <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--primary">
                    Get a Free Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="{{ url('portfolio') }}" class="bb-btn bb-btn--ghost">
                    Our Portfolio <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
            <ul class="bb-pagehero__stats bb-hero__item" style="--d:4">
                <li><strong>14</strong><span>Years Of Experience</span></li>
                <li><strong>150+</strong><span>Projects Completed</span></li>
                <li><strong>10+</strong><span>Clients World Wide</span></li>
            </ul>
        </div>
    </section>

    {{-- ================= VALUES ================= --}}
    <section class="bb-section bb-services" id="bb-values">
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">What we offer</p>
                <h2>Why Work With Us</h2>
            </div>
            <ul class="bb-services__grid">
                @foreach ($values as $i => $value)
                    <li class="bb-card" data-reveal style="--i:{{ $i }}">
                        <span class="bb-card__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        <div class="bb-card__icon"><i class="bi {{ $value['icon'] }}" aria-hidden="true"></i></div>
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ================= ABOUT THE COMPANY ================= --}}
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
                    <p><strong>150+</strong>Projects Completed</p>
                </div>
            </div>

            <div class="bb-about__copy" data-reveal="right">
                <p class="bb-eyebrow">About the company</p>
                <h2>We love and take pride in our work</h2>
                <p>BriskBrain specializes in custom Web development, custom PHP development and Mobile applications.
                    We love and take pride in our work. Pixel perfection and stunning design are our highly valued
                    goals in all our projects.</p>
                <p>Have an exciting project in mind? We sure want to hear about it. Don’t hesitate to contact us with
                    your thoughts and ideas, we would love to take part in achieving your dream project.</p>
                <a href="{{ url('contact') }}" class="bb-btn bb-btn--primary">
                    Contact Us <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= SKILLS ================= --}}
    <section class="bb-section bb-expertise" id="bb-skills">
        <div class="container bb-skillsplit">
            <div class="bb-skillsplit__copy" data-reveal="left">
                <p class="bb-eyebrow">Our skills</p>
                <h2>What We Do Best</h2>
                <p>Our skills and expertise help us take up challenging projects and come out with flying colors.
                    Pixel perfection and stunning design are our highly valued goals in all our projects.</p>
                <ul class="bb-checks">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Custom web &amp; PHP development</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Android &amp; iOS applications</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Clean, pixel-perfect design</li>
                </ul>
            </div>
            <ul class="bb-expertise__grid bb-expertise__grid--3">
                @foreach ($skills as $i => $skill)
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

    {{-- ================= OUR STORY (counterUp via .counter) ================= --}}
    <section class="bb-history bb-history--spaced" id="bb-story">
        <div class="container">
            <div class="bb-history__panel" data-reveal>
                <span class="bb-history__glow bb-history__glow--a" aria-hidden="true"></span>
                <span class="bb-history__glow bb-history__glow--b" aria-hidden="true"></span>
                <div class="bb-history__head">
                    <p class="bb-eyebrow bb-eyebrow--light">Since 2021</p>
                    <h2>Our Story</h2>
                </div>
                <ul class="bb-history__list">
                    <li>
                        <span class="bb-history__icon"><i class="bi bi-flag" aria-hidden="true"></i></span>
                        <div class="bb-history__num"><span class="counter" data-num="2021">2021</span></div>
                        <span class="bb-history__label">Established In</span>
                    </li>
                    <li>
                        <span class="bb-history__icon"><i class="bi bi-globe2" aria-hidden="true"></i></span>
                        <div class="bb-history__num"><span class="counter" data-num="10">10</span><span>+</span></div>
                        <span class="bb-history__label">Clients World Wide</span>
                    </li>
                    <li>
                        <span class="bb-history__icon"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
                        <div class="bb-history__num"><span class="counter" data-num="150">150</span><span>+</span></div>
                        <span class="bb-history__label">Projects Completed</span>
                    </li>
                    <li>
                        <span class="bb-history__icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                        <div class="bb-history__num"><span class="counter" data-num="5">5</span><span>+</span></div>
                        <span class="bb-history__label">Team Members</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="bb-cta">
        <div class="container">
            <div class="bb-cta__panel" data-reveal>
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
@endsection
