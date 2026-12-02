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
@php
    $reasons = [
        ['icon' => 'bi-lightbulb', 'title' => 'Expert Insights', 'text' => 'Gain knowledge from our team of professionals who live and breathe Website design and development.'],
        ['icon' => 'bi-tools', 'title' => 'Practical Tips', 'text' => 'Find actionable advice to help you tackle real-world challenges.'],
        ['icon' => 'bi-stars', 'title' => 'Inspiring Stories', 'text' => 'Discover how ideas are transformed into success stories.'],
    ];
@endphp

@include('frontend.partials.assets')

<div class="bb-home">

    @include('frontend.partials.page-hero', [
        'crumbs' => ['Home' => url('/'), 'Blog' => null],
        'title' => 'Welcome to Our',
        'highlight' => 'Blog',
        'lead' => 'Insights, stories, and updates about our work, industry trends, and much more.',
        'chips' => [
            ['bi-lightbulb', 'Expert Insights'],
            ['bi-tools', 'Practical Tips'],
            ['bi-stars', 'Inspiring Stories'],
            ['bi-code-slash', 'Web Development'],
        ],
        'secondary' => ['label' => 'Latest Posts', 'url' => '#bb-posts', 'class' => 'scroll-link'],
    ])

    {{-- ================= INTRO ================= --}}
    <section class="bb-section bb-services bb-detail">
        <div class="container">
            <div class="bb-detail__block">
                <div class="bb-prose">
                    <div class="bb-prose__head" data-reveal="left">
                        <p class="bb-eyebrow">Our blog</p>
                        <h2>Explore, Learn, and Get Inspired</h2>
                    </div>
                    <div class="bb-prose__body" data-reveal="right">
                        <p>Welcome to our corner of the internet, where we share insights, stories, and updates about our
                            work, industry trends, and much more.</p>
                        <p>Whether you're here to learn something new, stay updated, or spark your next big idea, we've got
                            you covered.</p>
                    </div>
                </div>
            </div>

            <div class="bb-detail__block">
                <div class="bb-head bb-head--center" data-reveal>
                    <p class="bb-eyebrow">Why follow our blog?</p>
                    <h2>Written by people who build</h2>
                </div>
                <ul class="bb-services__grid">
                    @foreach ($reasons as $i => $reason)
                        <li class="bb-card" data-reveal style="--i:{{ $i }}">
                            <span class="bb-card__num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                            <div class="bb-card__icon"><i class="bi {{ $reason['icon'] }}" aria-hidden="true"></i></div>
                            <h3>{{ $reason['title'] }}</h3>
                            <p>{{ $reason['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ================= POSTS ================= --}}
    <section class="bb-section bb-blog" id="bb-posts">
        <div class="container">
            <div class="bb-head bb-head--split" data-reveal>
                <div>
                    <p class="bb-eyebrow">Latest posts</p>
                    <h2>From the Blog</h2>
                </div>
            </div>

            <div class="bb-blog__layout">
                <div class="bb-blog__main">
                    <ul class="bb-posts">
                        @forelse ($posts as $post)
                            @php
                                $link = url('blogsingle/' . $post->slug);
                                $comments = $post->comments->count();
                            @endphp
                            <li class="bb-post" data-reveal style="--i:{{ $loop->index }}">
                                <a href="{{ $link }}" class="bb-post__media" tabindex="-1" aria-hidden="true">
                                    <img src="{{ $post->image }}" alt="" width="640" height="400" loading="lazy">
                                    <time class="bb-post__date" datetime="{{ $post->created_at->toDateString() }}">
                                        <strong>{{ $post->created_at->format('d') }}</strong>{{ $post->created_at->format('M Y') }}
                                    </time>
                                </a>
                                <div class="bb-post__body">
                                    <ul class="bb-post__meta">
                                        <li><i class="bi bi-person" aria-hidden="true"></i>By Admin</li>
                                        <li><i class="bi bi-chat-dots" aria-hidden="true"></i>{{ $comments ? $comments . ' ' . Str::plural('comment', $comments) : 'No comments yet' }}</li>
                                    </ul>
                                    <h3><a href="{{ $link }}">{{ $post->name }}</a></h3>
                                    <p>{{ Str::limit(trim(html_entity_decode(strip_tags($post->description))), 140) }}</p>
                                    <div class="bb-post__foot">
                                        <a href="{{ $link }}" class="bb-link">Read more <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                        @include('frontend.partials.share', ['url' => $link, 'name' => $post->name])
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="bb-post bb-post--empty">No posts yet — check back soon.</li>
                        @endforelse
                    </ul>

                    <div class="bb-pager">{{ $posts->links('vendor.pagination.bootstrap-4') }}</div>
                </div>

                @include('frontend.partials.blog-sidebar', ['recent' => $latestpost, 'archives' => $archives])
            </div>
        </div>
    </section>

    @include('frontend.partials.cta', [
        'heading' => 'Join the Conversation',
        'text' => "Have questions, insights, or thoughts? We'd love to hear from you! Comment on posts, share with your network, or reach out to us directly.",
    ])
</div>
@endsection
