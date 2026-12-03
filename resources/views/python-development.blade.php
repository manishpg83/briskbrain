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
@include('frontend.partials.tech-page', [
    'slug' => 'python-development',
    'hero' => [
        'title' => '',
        'highlight' => 'Python',
        'titleEnd' => 'Development Company',
        'lead' => 'Python web applications, APIs, automation and AI solutions built with Django, Flask and FastAPI.',
    ],
    'blocks' => [
        ['type' => 'text', 'eyebrow' => 'Overview', 'title' => 'Python Development Services', 'body' => [
            'BriskBrain Technologies is a <b>Python development company</b> in Ahmedabad, India. We build web applications, REST APIs, automation tools and data-driven solutions using Python and frameworks such as Django, Flask and FastAPI, for startups and businesses worldwide.',
            'From property and booking platforms to internal tools that save hours of manual work, our Python developers turn your requirements into reliable, scalable software.',
        ]],
        ['type' => 'features', 'eyebrow' => 'What we offer', 'title' => 'Our Python Development Services', 'items' => [
            ['bi-globe2', 'Web Development', 'Scalable, secure web applications built with Django, Flask or FastAPI.'],
            ['bi-plug', 'API Development', 'REST and GraphQL APIs that connect your apps, partners and third-party services.'],
            ['bi-cpu', 'Machine Learning & AI', 'AI-powered features and machine learning models using TensorFlow, PyTorch and scikit-learn.'],
            ['bi-bar-chart-line', 'Data Analysis & Visualization', 'Turn raw data into reports and dashboards with Pandas, NumPy and Matplotlib.'],
            ['bi-robot', 'Automation & Scripting', 'Scripts and tools that automate repetitive tasks, data entry and workflows.'],
            ['bi-grid-1x2', 'Custom Software', 'CRM, ERP, inventory and other business systems built around your processes.'],
            ['bi-cloud-arrow-up', 'DevOps & Cloud', 'Automated deployment, monitoring and infrastructure on AWS and other clouds.'],
            ['bi-clipboard-check', 'Testing & QA', 'Automated tests with pytest and unittest to keep your software reliable.'],
            ['bi-mortarboard', 'Consulting', 'Architecture reviews, code reviews and performance advice for your Python projects.'],
            ['bi-tools', 'Maintenance & Support', 'Bug fixes, security updates, performance tuning and new features after launch.'],
        ]],
        ['type' => 'faq', 'title' => 'Python Development FAQs', 'items' => [
            ['Which Python framework is best for my project?', 'Django suits full-featured web applications with admin panels, Flask suits smaller and flexible apps, and FastAPI is ideal for fast, modern APIs. We recommend the right one after understanding your requirements.'],
            ['Can you add AI features to my existing application?', 'Yes. We can integrate AI features such as chatbots, recommendations, text analysis and automation into your existing web application through APIs.'],
            ['Can I hire a dedicated Python developer?', 'Yes. Our Python developers are available full-time, part-time or on an hourly basis.'],
            ['How much does Python development cost?', 'It depends on the scope and features of your project. Share your requirements and we will send a free, detailed quote.'],
        ]],
    ],
    'works' => [
        // ['Ohtel', 'Python', 'Ohtel.webp', 'https://ohtelglobal.com/'],
        ['Newhom', 'Python', 'newhome.webp', 'https://newhom.in/'],
    ],
])
@endsection
