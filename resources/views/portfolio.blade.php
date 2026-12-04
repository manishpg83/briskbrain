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
    $filters = [
        'codeigniter' => 'CodeIgniter',
        'laravel' => 'Laravel',
        'magento' => 'Magento',
        'php' => 'PHP',
        'webdesign' => 'Web Design',
        'wordpress' => 'WordPress',
        'yii' => 'Yii/Yii2',
        'shopify' => 'Shopify',
        'python' => 'Python',
    ];

    // [title, technology label, image, live url|null, filter keys]
    $works = [
        ['Deliverywale', 'Laravel', 'deliverywale.webp', '#', ['laravel']],
        ['Khello', 'Laravel', 'khello.webp', 'https://khello.com.au/', ['laravel']],
        ['Celergen Swiss', 'Laravel', 'celergen.webp', 'https://celergenswiss.com/', ['laravel']],
        ['Swiss Caviarlieri', 'Laravel', 'caviarlieri.webp', 'http://51.21.188.137/', ['laravel']],
        // ['Klotho', 'Laravel', 'klotho.webp', 'http://13.61.248.76/', ['laravel']],
        ['Viscap', 'Web Design', 'viscap.webp', 'https://www.viscap-cs.com/', ['webdesign']],
        ['Wellra', 'Web Design', 'wellra.webp', 'https://wellrajuicer.com/', ['webdesign']],
        ['Digialch', 'WordPress', 'digialch.webp', 'https://digialch.com/', ['wordpress']],
        ['G4gift', 'WordPress', 'g4gift.webp', 'https://g4gift.in/', ['wordpress']],
        ['Princetoncryo', 'Magento', 'PrincetonCryo.webp', 'https://princetoncryo.com/', ['magento']],
        ['Ledtronix', 'Shopify', 'ledtronix-new.webp', 'https://ledtronix.co.za/', ['shopify']],
        ['myk-go', 'Shopify', 'myk-go.webp', 'https://myk-go.com/', ['shopify']],
        ['Shopdap', 'Magento', 'shopdap.webp', 'https://www.shopdap.com/', ['magento']],
        // ['Trackie', 'Yii/Yii2', 'Trackie.webp', 'https://futuera.mytrackie.com/', ['yii']],
        // ['webcado-kunden', 'WordPress', 'swiss.webp', 'https://webcado-kunden.de/', ['wordpress']],
        ['Linksupply', 'WordPress', 'linksupply.webp', 'https://linksupply.ie/', ['wordpress']],
        // ['Maximumpaidsurveys', 'WordPress', 'Maximumpaidsurveys.webp', 'https://maximumpaidsurveys.com/', ['wordpress']],
        ['Fanous', 'Magento', 'Fanous.webp', 'https://fanous.com/', ['magento']],
        ['ScanUrl', 'PHP', 'ScanURL.webp', 'https://scanurl.net/', ['php']],
        // ['Clickwik', 'Laravel', 'clickwik.webp', 'https://clickwik.in/', ['laravel']],
        ['Nchealthhub', 'Laravel', 'nclhealth.webp', 'https://www.nchealthhub.com/', ['laravel']],
        ['Crowdreviews', 'Yii/Yii2', 'Crowdreviews.webp', 'https://www.crowdreviews.com/', ['yii']],
        ['Fornebu Pizza', 'CodeIgniter', 'fornebu-pizza.webp', 'https://fornebu.pizza/', ['codeigniter']],
        ['Vocalegalglobal', 'CodeIgniter', 'Vocalegalglobal.webp', 'https://www.vocalegalglobal.com/', ['codeigniter']],
        // ['Niceg', 'Shopify', 'Niceg.webp', 'https://www.niceg.com/', ['shopify']],
        // ['Plasticblades and scraperite', 'CodeIgniter / Magento', 'plasticblades.webp', 'https://resellers.scraperite.com/plasticblades/', ['codeigniter', 'magento']],
        ['Royalwholesalecandy', 'Magento', 'royalwholesalecandy.webp', 'https://royalwholesalecandy.com/', ['magento']],
        ['Snaggletoothstudio', 'Magento', 'Snaggletoothstudio.webp', 'https://snaggletoothstudios.com/', ['magento']],
        ['Eaprincipals', 'WordPress', 'Eaprincipals.webp', 'https://eaprincipals.com/', ['wordpress']],
        ['Custom Plugin Frontend', 'WordPress', 'cutom_plugin_frontend.webp', null, ['wordpress']],
        ['Asset Tracking Management', 'Laravel', 'Assets-Management.webp', null, ['laravel']],
        ['Custom Plugin Backend', 'WordPress', 'cutom_plugin_backend.webp', null, ['wordpress']],
        // ['Vissco', 'Shopify', 'vissco.webp', 'https://www.vissconext.com/', ['webdesign', 'shopify']],
        ['DrWeiss', 'WordPress', 'weiss.webp', 'https://www.drweiss.com/', ['wordpress']],
        // ['Ohtel', 'Python', 'ohtel.png', 'https://www.ohtel.in/', ['python']],
        ['Newhom', 'Python', 'newhome.webp', 'https://newhom.in/', ['python']],
    ];

    $counts = array_count_values(array_merge(...array_column($works, 4)));
@endphp

@include('frontend.partials.assets')

<div class="bb-home">

    @include('frontend.partials.page-hero', [
        'crumbs' => ['Home' => url('/'), 'Portfolio' => null],
        'title' => 'Our',
        'highlight' => 'Portfolio',
        'lead' => 'A selection of websites, online stores and web applications we have designed and built for clients worldwide.',
        'chips' => [
            ['bi-layers', 'Laravel'],
            ['bi-wordpress', 'WordPress'],
            ['bi-cart3', 'Magento'],
            ['bi-bag', 'Shopify'],
        ],
        'secondary' => ['label' => 'Browse Projects', 'url' => '#bb-work', 'class' => 'scroll-link'],
    ])

    {{-- ================= PROJECTS ================= --}}
    <section class="bb-section bb-services bb-portfolio bb-gallery" id="bb-work">
        <div class="container">
            <div class="bb-head bb-head--center" data-reveal>
                <p class="bb-eyebrow">{{ count($works) }} projects</p>
                <h2>Latest from Our Lovely Work</h2>
            </div>

            <div class="bb-filters" role="group" aria-label="Filter projects by technology" data-reveal>
                <button type="button" class="is-active" data-filter="*" aria-pressed="true">All <span>{{ count($works) }}</span></button>
                @foreach ($filters as $key => $label)
                    <button type="button" data-filter="{{ $key }}" aria-pressed="false">{{ $label }} <span>{{ $counts[$key] ?? 0 }}</span></button>
                @endforeach
            </div>

            <ul class="bb-portfolio__grid" data-gallery>
                @foreach ($works as $work)
                    @php $img = asset('assets/frontend/img/portfoliyo/' . $work[2]); @endphp
                    <li class="bb-work" data-reveal data-cats="{{ implode(' ', $work[4]) }}" style="--i:{{ $loop->index % 3 }}">
                        <div class="bb-work__media">
                            <img src="{{ $img }}" alt="{{ $work[0] }} – {{ $work[1] }} project by BriskBrain Technologies" width="400" height="300" loading="lazy">
                            <div class="bb-work__overlay">
                                <a class="galleryItem bb-work__btn" href="{{ $img }}" aria-label="Expand {{ $work[0] }} project image"><i class="bi bi-arrows-angle-expand" aria-hidden="true"></i></a>
                                @if ($work[3])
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
            <p class="bb-gallery__status" aria-live="polite"></p>
        </div>
    </section>

    {{-- ================= SERVICES ================= --}}
    <section class="bb-section bb-expertise bb-detail__more">
        <div class="container">
            <div class="bb-head bb-head--split" data-reveal>
                <div>
                    <p class="bb-eyebrow">Behind the work</p>
                    <h2>Development Services</h2>
                </div>
                <a href="{{ url('services') }}" class="bb-link">All services <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @include('frontend.partials.tech-cards')
        </div>
    </section>

    @include('frontend.partials.cta')
</div>

<script>
    (function () {
        var buttons = document.querySelectorAll('.bb-filters button');
        var cards = document.querySelectorAll('[data-gallery] .bb-work');
        var status = document.querySelector('.bb-gallery__status');

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                var filter = button.getAttribute('data-filter');
                var shown = 0;

                buttons.forEach(function (b) {
                    b.classList.toggle('is-active', b === button);
                    b.setAttribute('aria-pressed', String(b === button));
                });

                cards.forEach(function (card) {
                    var match = filter === '*' || card.getAttribute('data-cats').split(' ').indexOf(filter) !== -1;
                    card.hidden = !match;
                    if (match) {
                        shown++;
                        // Replay a short entrance so the grid change is visible
                        card.classList.remove('is-filtered');
                        void card.offsetWidth;
                        card.classList.add('is-filtered', 'is-in', 'is-settled');
                    }
                });

                status.textContent = shown + ' ' + (shown === 1 ? 'project' : 'projects') + ' shown';
            });
        });
    })();
</script>
@endsection
