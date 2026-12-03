@extends('layouts.app')
@section('title', $viewblogs->name . ' - BriskBrain Technologies')
@section('meta-title', $viewblogs->meta_title . ' - BriskBrain Technologies')
@section('meta-description', $viewblogs->meta_description)
@section('meta-keywords', $viewblogs->meta_keywords)

@section('og-title', $viewblogs->meta_title)
@section('og-description', $viewblogs->meta_description)
@section('og-url', url()->current())
@section('og-site-name', 'BriskBrain Technologies')
@section('og-type', 'article')
@section('og-locale', 'en_US')
@section('og-image', asset(ltrim($viewblogs->image, '/')))

@push('schema')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $viewblogs->name,
        'description' => $viewblogs->meta_description,
        'image' => asset(ltrim($viewblogs->image, '/')),
        'datePublished' => optional($viewblogs->created_at)->toIso8601String(),
        'dateModified' => optional($viewblogs->updated_at ?? $viewblogs->created_at)->toIso8601String(),
        'mainEntityOfPage' => url()->current(),
        'author' => ['@type' => 'Organization', 'name' => 'BriskBrain Technologies', 'url' => url('/')],
        'publisher' => ['@id' => url('/') . '/#organization'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
@php
    $comments = $viewblogs->comments->sortByDesc('created_at')->values();
    $count = $comments->count();
@endphp

@include('frontend.partials.assets')

<div class="bb-home">

    {{-- ================= ARTICLE HERO ================= --}}
    <section class="bb-pagehero bb-pagehero--article" id="bb-hero">
        <div class="bb-hero__bg" aria-hidden="true">
            <span class="bb-blob bb-blob--a"></span>
            <span class="bb-blob bb-blob--c"></span>
            <span class="bb-hero__grid"></span>
            <span class="bb-pagehero__ring bb-pagehero__ring--l"></span>
        </div>
        <div class="container bb-pagehero__inner">
            <nav class="bb-crumbs bb-hero__item" style="--d:0" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <a href="{{ url('blog') }}">Blog</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">{{ Str::limit($viewblogs->name, 32) }}</span>
            </nav>
            <h1 class="bb-pagehero__title bb-hero__item" style="--d:1">{{ $viewblogs->name }}</h1>
            <ul class="bb-post__meta bb-post__meta--hero bb-hero__item" style="--d:2">
                <li><i class="bi bi-calendar3" aria-hidden="true"></i>{{ $viewblogs->created_at->format('F d, Y') }}</li>
                <li><i class="bi bi-person" aria-hidden="true"></i>By Admin</li>
                <li><a href="#bb-comments" class="scroll-link"><i class="bi bi-chat-dots" aria-hidden="true"></i>{{ $count ? $count . ' ' . Str::plural('comment', $count) : 'No comments yet' }}</a></li>
            </ul>
        </div>
    </section>

    {{-- ================= ARTICLE ================= --}}
    <section class="bb-section bb-services bb-blog bb-blog--single">
        <div class="container bb-blog__layout">
            <div class="bb-blog__main">
                <article class="bb-article">
                    <figure class="bb-article__cover" data-reveal>
                        <img src="{{ $viewblogs->image }}" alt="{{ $viewblogs->name }}" width="1200" height="700">
                    </figure>

                    <div class="bb-article__body" data-reveal>
                        {!! $viewblogs->description !!}
                    </div>

                    <div class="bb-article__share" data-reveal>
                        <span>Share this post</span>
                        @include('frontend.partials.share', ['url' => url()->current(), 'name' => $viewblogs->name])
                    </div>
                </article>

                {{-- ================= COMMENTS ================= --}}
                <div class="bb-discuss" id="bb-comments" data-reveal>
                    <h2>Comments <span>{{ $count }}</span></h2>

                    @if ($count)
                        @include('commentsDisplay', ['comments' => $comments, 'post_id' => $viewblogs->id])
                    @else
                        <p class="bb-discuss__empty">No comments yet — be the first to share your thoughts.</p>
                    @endif

                    <div class="bb-discuss__form">
                        <h3>Leave a comment</h3>
                        <form method="post" action="{{ route('comments.store') }}" class="bb-form">
                            @csrf
                            @include('partials.spam-guard')
                            <div class="bb-form__grid">
                                @if (!auth()->check())
                                    <div class="bb-field">
                                        <label for="c-name">Your name</label>
                                        <input type="text" name="name" id="c-name" autocomplete="name" placeholder="John Smith">
                                    </div>
                                    <div class="bb-field">
                                        <label for="c-email">Your email</label>
                                        <input type="email" name="email" id="c-email" autocomplete="email" placeholder="you@company.com">
                                    </div>
                                @endif
                                <div class="bb-field bb-field--full">
                                    <label for="c-body">Comment</label>
                                    <textarea name="body" id="c-body" rows="5" placeholder="Share your thoughts" required></textarea>
                                </div>
                            </div>
                            <input type="hidden" name="post_id" value="{{ $viewblogs->id }}">
                            <button type="submit" class="bb-btn bb-btn--primary">
                                Add Comment <i class="bi bi-send" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @include('frontend.partials.blog-sidebar', ['recent' => $latestposts, 'archives' => $archives])
        </div>
    </section>

    @include('frontend.partials.cta')
</div>

<script>
    document.addEventListener('click', function (e) {
        var toggle = e.target.closest('[data-reply-toggle]');
        if (toggle) {
            var form = toggle.nextElementSibling;
            form.hidden = !form.hidden;
            toggle.setAttribute('aria-expanded', String(!form.hidden));
            if (!form.hidden) form.querySelector('textarea').focus();
            return;
        }

        var more = e.target.closest('[data-more-comments]');
        if (more) {
            var hidden = document.querySelectorAll('.bb-comment[data-more][hidden]');
            for (var i = 0; i < hidden.length && i < 5; i++) hidden[i].hidden = false;
            if (hidden.length <= 5) more.remove();
        }
    });
</script>
@endsection
