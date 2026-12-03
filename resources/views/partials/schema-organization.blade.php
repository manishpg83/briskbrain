{{--
    Site-wide structured data (schema.org) so Google can show the business name,
    logo, contact details and social profiles. Included once in layouts/app.
    Check changes with https://search.google.com/test/rich-results
--}}
@php
    $home = url('/');
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['Organization', 'ProfessionalService'],
                '@id' => $home . '/#organization',
                'name' => 'BriskBrain Technologies',
                'alternateName' => 'BriskBrain',
                'url' => $home . '/',
                'logo' => asset('assets/frontend/img/briskbraintech-logo.png'),
                'image' => asset('assets/frontend/img/og-briskbrain.jpg'),
                'description' => 'Web design and development company building custom websites, eCommerce stores and mobile apps with Laravel, WordPress, Magento, Shopify and Python.',
                'email' => 'hello@briskbraintech.com',
                'telephone' => '+91-9428889935',
                'priceRange' => '$$',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'E-1205, Ganesh Glory 11, Jagatpur Road, Off S. G. Highway',
                    'addressLocality' => 'Ahmedabad',
                    'addressRegion' => 'Gujarat',
                    'postalCode' => '382470',
                    'addressCountry' => 'IN',
                ],
                'areaServed' => 'Worldwide',
                'knowsAbout' => ['Web Design', 'Web Development', 'Laravel', 'WordPress', 'Magento', 'Shopify', 'CodeIgniter', 'Yii', 'Python', 'Mobile App Development', 'eCommerce Development'],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => '+91-9428889935',
                    'email' => 'hello@briskbraintech.com',
                    'contactType' => 'sales',
                    'availableLanguage' => ['English', 'Hindi', 'Gujarati'],
                ],
                'sameAs' => [
                    'https://www.linkedin.com/company/briskbrain/',
                    'https://www.facebook.com/BriskBrainTechnologies',
                    'https://www.instagram.com/briskbrain_technologies',
                    'https://twitter.com/BriskBrain2',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $home . '/#website',
                'url' => $home . '/',
                'name' => 'BriskBrain Technologies',
                'publisher' => ['@id' => $home . '/#organization'],
                'inLanguage' => 'en',
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
