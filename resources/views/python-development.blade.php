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
        'titleEnd' => 'Development',
        'lead' => 'From web development to data analysis, machine learning, automation and more.',
    ],
    'blocks' => [
        ['type' => 'text', 'title' => 'Python Development Services', 'body' => [
            'Python development services encompass a wide range of offerings tailored to various needs, from web development to data analysis, machine learning, automation and more. We are providing below Python development services.',
        ]],
        ['type' => 'features', 'eyebrow' => 'What we offer', 'title' => 'Our Python Services', 'items' => [
            ['bi-globe2', 'Web Development', 'Building web applications using Python frameworks like Flask, Django, or FastAPI. These frameworks provide tools and libraries for developing scalable, secure, and feature-rich web applications.'],
            ['bi-bar-chart-line', 'Data Analysis and Visualization', 'Leveraging Python libraries such as Pandas, NumPy, Matplotlib, and Seaborn to analyze data, derive insights, and create visualizations for reporting and decision-making.'],
            ['bi-cpu', 'Machine Learning and AI', 'Developing machine learning models and AI applications using libraries like TensorFlow, PyTorch, scikit-learn, and Keras. Python’s simplicity and extensive libraries make it a popular choice for building and deploying ML and AI solutions.'],
            ['bi-robot', 'Automation and Scripting', 'Writing scripts and automation tools to streamline repetitive tasks, automate workflows, and improve productivity. Python’s simplicity, readability, and cross-platform compatibility make it ideal for automation purposes.'],
            ['bi-grid-1x2', 'Custom Software Development', 'Building custom software solutions tailored to specific business needs, including CRM systems, ERP systems, inventory management systems, and more, using Python and relevant frameworks.'],
            ['bi-plug', 'API Development', 'Creating RESTful or GraphQL APIs using Python frameworks like Flask, Django REST Framework, or FastAPI. APIs enable communication between different software systems and facilitate data exchange.'],
            ['bi-cloud-arrow-up', 'DevOps and Cloud Infrastructure', 'Using Python to automate infrastructure provisioning, deployment, monitoring, and management tasks in DevOps workflows. Python libraries like Fabric, Ansible, and Boto3 are commonly used for this purpose.'],
            ['bi-clipboard-check', 'Testing and Quality Assurance', 'Writing test scripts and performing automated testing using Python testing frameworks such as pytest, unittest, and behave to ensure the quality and reliability of software applications.'],
            ['bi-mortarboard', 'Consulting and Training', 'Providing consulting services and training sessions on Python best practices, architecture design, code reviews, performance optimization, and more to improve development processes and outcomes.'],
            ['bi-tools', 'Maintenance and Support', 'Offering ongoing maintenance, support, and optimization services for existing Python applications, including bug fixes, performance tuning, security updates, and feature enhancements.'],
        ]],
    ],
    'works' => [
        ['Ohtel', 'Python', 'Ohtel.webp', 'https://ohtelglobal.com/'],
        ['Newhom', 'Python', 'newhome.webp', 'https://www.newhom.com.au/'],
    ],
])
@endsection
