{{--
    Inner-page hero.
    $crumbs  — [label => url|null], the last one is the current page
    $title   — plain text before the highlight
    $highlight, $titleEnd — gradient part and optional trailing text
    $lead    — subtitle
    $chips   — up to 4 [icon, label] floating badges (desktop only)
    $secondary — optional [label, url, class] for the ghost button
--}}
@php
    $chips = array_slice($chips ?? [], 0, 4);
    $secondary = $secondary ?? ['label' => 'Our Portfolio', 'url' => url('portfolio'), 'class' => ''];
@endphp
<section class="bb-pagehero" id="bb-hero">
    <div class="bb-hero__bg" aria-hidden="true">
        <span class="bb-blob bb-blob--a"></span>
        <span class="bb-blob bb-blob--b"></span>
        <span class="bb-blob bb-blob--c"></span>
        <span class="bb-hero__grid"></span>
        <span class="bb-pagehero__ring bb-pagehero__ring--l"></span>
        <span class="bb-pagehero__ring bb-pagehero__ring--r"></span>
    </div>

    @if ($chips)
        <div class="container bb-pagehero__deco" aria-hidden="true">
            @foreach ($chips as $i => $chip)
                <div class="bb-chip bb-pagehero__chip bb-pagehero__chip--{{ $i + 1 }}"><i class="bi {{ $chip[0] }}"></i>{{ $chip[1] }}</div>
            @endforeach
        </div>
    @endif

    <div class="container bb-pagehero__inner">
        <nav class="bb-crumbs bb-hero__item" style="--d:0" aria-label="Breadcrumb">
            @foreach ($crumbs as $label => $url)
                @if ($loop->last)
                    <span aria-current="page">{{ $label }}</span>
                @else
                    <a href="{{ $url }}">{{ $label }}</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
                @endif
            @endforeach
        </nav>
        <h1 class="bb-pagehero__title bb-hero__item" style="--d:1">
            {{ $title }} <span class="bb-grad-text">{{ $highlight }}</span> {{ $titleEnd ?? '' }}
        </h1>
        @if (!empty($lead))
            <p class="bb-pagehero__lead bb-hero__item" style="--d:2">{{ $lead }}</p>
        @endif
        <div class="bb-hero__actions bb-pagehero__actions bb-hero__item" style="--d:3">
            <a href="#myModal" data-toggle="modal" class="bb-btn bb-btn--primary">
                Request an Enquiry <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
            <a href="{{ $secondary['url'] }}" class="bb-btn bb-btn--ghost {{ $secondary['class'] ?? '' }}">
                {{ $secondary['label'] }} <i class="bi bi-arrow-down-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

{{-- Breadcrumb structured data, built from the same $crumbs as the visible trail --}}
@push('schema')
    @php
        $bbCrumbItems = [];
        foreach (array_keys($crumbs) as $i => $label) {
            $bbCrumbItems[] = array_filter([
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $label,
                'item' => $crumbs[$label] ?: url()->current(),
            ]);
        }
    @endphp
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $bbCrumbItems], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
