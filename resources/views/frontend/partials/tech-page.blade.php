{{--
    Technology service page (Laravel, Yii, Magento, ...).
    $slug    — route slug, used to leave this page out of "Other services"
    $hero    — page-hero params: title, highlight, titleEnd, lead
    $blocks  — content blocks, rendered in order:
               ['type' => 'text',     'eyebrow', 'title', 'body' => [html paragraphs]]
               ['type' => 'list',     'eyebrow', 'title', 'items' => [html]]
               ['type' => 'features', 'eyebrow', 'title', 'items' => [[icon, title, text]]]
               ['type' => 'faq',      'eyebrow', 'title', 'items' => [[question, answer]]]  (also output as FAQPage schema)
    $works   — related portfolio: [title, tech, img, url|null]
    Block copy is static, trusted HTML written in the page views.
--}}
@php
    // Short list items and feature titles double as the hero's floating chips
    $chipIcons = ['bi-check2-circle', 'bi-lightning-charge', 'bi-shield-check', 'bi-gear'];
    $chips = [];
    foreach ($blocks as $block) {
        foreach ($block['items'] ?? [] as $item) {
            $label = trim(strip_tags(is_array($item) ? $item[1] : $item));
            if (strlen($label) <= 28 && count($chips) < 4) {
                $chips[] = [$chipIcons[count($chips)], $label];
            }
        }
    }
@endphp

@include('frontend.partials.assets')

<div class="bb-home">

    @include('frontend.partials.page-hero', $hero + [
        'crumbs' => ['Home' => url('/'), 'Services' => url('services'), $hero['highlight'] => null],
        'chips' => $chips,
        'secondary' => ['label' => 'Related Work', 'url' => '#bb-work', 'class' => 'scroll-link'],
    ])

    {{-- ================= DETAILS ================= --}}
    <section class="bb-section bb-services bb-detail">
        <div class="container">
            @foreach ($blocks as $block)
                <div class="bb-detail__block">
                    @if ($block['type'] === 'text')
                        <div class="bb-prose">
                            <div class="bb-prose__head" data-reveal="left">
                                <p class="bb-eyebrow">{{ $block['eyebrow'] ?? 'Overview' }}</p>
                                <h2>{{ $block['title'] }}</h2>
                            </div>
                            <div class="bb-prose__body" data-reveal="right">
                                @foreach ($block['body'] as $paragraph)
                                    <p>{!! $paragraph !!}</p>
                                @endforeach
                            </div>
                        </div>
                    @elseif ($block['type'] === 'list')
                        @php $long = max(array_map(fn ($i) => strlen(strip_tags($i)), $block['items'])) > 60; @endphp
                        <div class="bb-head" data-reveal>
                            <p class="bb-eyebrow">{{ $block['eyebrow'] ?? 'What we offer' }}</p>
                            <h2>{{ $block['title'] }}</h2>
                        </div>
                        <ul class="bb-checkgrid {{ $long ? 'bb-checkgrid--long' : '' }}">
                            @foreach ($block['items'] as $item)
                                <li data-reveal style="--i:{{ $loop->index % 6 }}">
                                    <i class="bi bi-check2" aria-hidden="true"></i><span>{!! $item !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    @elseif ($block['type'] === 'features')
                        @php
                            $count = count($block['items']);
                            $cols = $count % 4 === 0 ? 4 : ($count % 3 === 0 ? 3 : 2);
                        @endphp
                        <div class="bb-head" data-reveal>
                            <p class="bb-eyebrow">{{ $block['eyebrow'] ?? 'Why choose us' }}</p>
                            <h2>{{ $block['title'] }}</h2>
                        </div>
                        <ul class="bb-services__grid bb-featgrid bb-featgrid--{{ $cols }}">
                            @foreach ($block['items'] as $item)
                                <li class="bb-card" data-reveal style="--i:{{ $loop->index % 6 }}">
                                    <span class="bb-card__num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                    <div class="bb-card__icon"><i class="bi {{ $item[0] }}" aria-hidden="true"></i></div>
                                    <h3>{{ $item[1] }}</h3>
                                    <p>{{ $item[2] }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @elseif ($block['type'] === 'faq')
                        <div class="bb-head bb-head--center" data-reveal>
                            <p class="bb-eyebrow">{{ $block['eyebrow'] ?? 'FAQ' }}</p>
                            <h2>{{ $block['title'] }}</h2>
                        </div>
                        <div class="bb-faq">
                            @foreach ($block['items'] as $item)
                                <details class="bb-faq__item" data-reveal style="--i:{{ $loop->index % 6 }}" @if ($loop->first) open @endif>
                                    <summary><h3>{{ $item[0] }}</h3><i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                                    <p>{!! $item[1] !!}</p>
                                </details>
                            @endforeach
                        </div>
                        @push('schema')
                            <script type="application/ld+json">{!! json_encode([
                                '@context' => 'https://schema.org',
                                '@type' => 'FAQPage',
                                'mainEntity' => array_map(fn ($q) => [
                                    '@type' => 'Question',
                                    'name' => $q[0],
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($q[1])],
                                ], $block['items']),
                            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
                        @endpush
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= RELATED WORK ================= --}}
    @if (!empty($works))
        <section class="bb-section bb-portfolio bb-detail__work" id="bb-work">
            <div class="container">
                <div class="bb-head bb-head--split" data-reveal>
                    <div>
                        <p class="bb-eyebrow">Our portfolio</p>
                        <h2>Related Work</h2>
                    </div>
                    <a href="{{ url('portfolio') }}" class="bb-link">Full Portfolio <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <ul class="bb-portfolio__grid">
                    @foreach ($works as $work)
                        @php $img = asset('assets/frontend/img/portfoliyo/' . $work[2]); @endphp
                        <li class="bb-work" data-reveal style="--i:{{ $loop->index % 3 }}">
                            <div class="bb-work__media">
                                <img src="{{ $img }}" alt="{{ $work[0] }} – {{ $work[1] }} project by BriskBrain Technologies" width="400" height="300" loading="lazy">
                                <div class="bb-work__overlay">
                                    <a class="galleryItem bb-work__btn" href="{{ $img }}" aria-label="Expand {{ $work[0] }} project image"><i class="bi bi-arrows-angle-expand" aria-hidden="true"></i></a>
                                    @if (!empty($work[3]))
                                        <a class="bb-work__btn" href="{{ $work[3] }}" target="_blank" rel="noopener" aria-label="Visit {{ $work[0] }} website"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                                    @endif
                                </div>
                            </div>
                            <div class="bb-work__meta">
                                <div>
                                    <h3>{{ $work[0] }}</h3>
                                    <p>{{ $work[1] }}</p>
                                </div>
                                <span class="bb-work__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ================= OTHER SERVICES ================= --}}
    <section class="bb-section bb-expertise bb-detail__more">
        <div class="container">
            <div class="bb-head bb-head--split" data-reveal>
                <div>
                    <p class="bb-eyebrow">Explore more</p>
                    <h2>Other Services</h2>
                </div>
                <a href="{{ url('services') }}" class="bb-link">All services <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @include('frontend.partials.tech-cards', ['exclude' => $slug])
        </div>
    </section>

    @include('frontend.partials.cta')
</div>
