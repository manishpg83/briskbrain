@extends('layouts.app')
@section('title', $title)
@section('robots', 'noindex, follow')
@section('meta-title', $metaTitle)
@section('meta-description', $metaDescription)
@section('content')
@php
    // One burst of confetti: [left %, delay ms, rotation deg, colour]
    $colors = ['#16172f', '#f68712', '#b85400', '#ffc266', '#e2740a', '#2a2d5a'];
    $confetti = [];
    for ($i = 0; $i < 28; $i++) {
        $confetti[] = [($i * 37) % 100, ($i * 53) % 700, ($i * 47) % 180 - 90, $colors[$i % count($colors)]];
    }
@endphp

@include('frontend.partials.assets')

<div class="bb-home">

    <section class="bb-pagehero bb-thanks" id="bb-hero">
        <div class="bb-hero__bg" aria-hidden="true">
            <span class="bb-blob bb-blob--a"></span>
            <span class="bb-blob bb-blob--b"></span>
            <span class="bb-blob bb-blob--c"></span>
            <span class="bb-hero__grid"></span>
            <span class="bb-pagehero__ring bb-pagehero__ring--l"></span>
            <span class="bb-pagehero__ring bb-pagehero__ring--r"></span>
        </div>

        <div class="bb-confetti" aria-hidden="true">
            @foreach ($confetti as [$left, $delay, $rotate, $color])
                <i style="--x:{{ $left }}%; --d:{{ $delay }}ms; --r:{{ $rotate }}deg; --c:{{ $color }}"></i>
            @endforeach
        </div>

        <div class="container">
            <div class="bb-thanks__card bb-hero__item" style="--d:0">
                <div class="bb-thanks__check" aria-hidden="true">
                    <svg viewBox="0 0 52 52" focusable="false">
                        <circle cx="26" cy="26" r="24" />
                        <path d="M15 27l7 7 15-16" />
                    </svg>
                </div>
                <p class="bb-eyebrow">Message received</p>
                <h1 class="bb-pagehero__title">Thank You for <span class="bb-grad-text">Contacting Us!</span></h1>
                <p class="bb-pagehero__lead">We appreciate your feedback and will get back to you as soon as possible.</p>
                <div class="bb-hero__actions bb-pagehero__actions">
                    <a href="{{ route('home') }}" class="bb-btn bb-btn--primary">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Home
                    </a>
                    <a href="{{ url('portfolio') }}" class="bb-btn bb-btn--ghost">
                        See Our Work <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="bb-thanks__social">
                    <span>Follow us while you wait</span>
                    <div class="bb-share">
                        <a href="https://www.facebook.com/BriskBrainTechnologies/" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                        <a href="https://teams.microsoft.com/l/chat/0/0?users=manish.bhuvait@gmail.com" target="_blank" rel="noopener" aria-label="Chat on Microsoft Teams"><i class="bi bi-microsoft-teams" aria-hidden="true"></i></a>
                        <a href="https://www.linkedin.com/company/briskbrain/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                        <a href="https://twitter.com/BriskBrain2" target="_blank" rel="noopener" aria-label="Twitter"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bb-section bb-services bb-detail__more">
        <div class="container">
            <div class="bb-head bb-head--split" data-reveal>
                <div>
                    <p class="bb-eyebrow">Explore more</p>
                    <h2>Our Services</h2>
                </div>
                <a href="{{ url('services') }}" class="bb-link">All services <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @include('frontend.partials.tech-cards')
        </div>
    </section>
</div>
@endsection
