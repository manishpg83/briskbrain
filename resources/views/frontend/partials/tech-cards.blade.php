{{-- Grid of technology service pages. $exclude — slug of the current page, if any --}}
@php
    $techs = [
        'laravel-development' => ['icon' => 'bi-layers', 'name' => 'Laravel Development', 'text' => 'Feature-rich, agile applications built on the Laravel PHP framework.'],
        'yii-yii2-development' => ['icon' => 'bi-boxes', 'name' => 'Yii/Yii2 Framework Development', 'text' => 'Fast, secure MVC applications, extensions and enterprise portals.'],
        'codeigniter-development' => ['icon' => 'bi-fire', 'name' => 'CodeIgniter Development', 'text' => 'Lightweight, quick and secure web applications with CodeIgniter.'],
        'python-development' => ['icon' => 'bi-filetype-py', 'name' => 'Python Development', 'text' => 'Web apps, APIs, data analysis, machine learning and automation.'],
        'magento-development' => ['icon' => 'bi-cart3', 'name' => 'Magento E-Commerce Development', 'text' => 'Magento 2 stores, extensions, upgrades and speed optimization.'],
        'wordpress-development' => ['icon' => 'bi-wordpress', 'name' => 'WordPress Development', 'text' => 'Custom themes, plugins, WooCommerce and PSD/HTML to WordPress.'],
        'custom-php-development' => ['icon' => 'bi-filetype-php', 'name' => 'Custom PHP Development', 'text' => 'Dynamic, database-driven enterprise web systems in PHP and MySQL.'],
    ];
    unset($techs[$exclude ?? '']);
@endphp
<ul class="bb-techgrid">
    @foreach ($techs as $slug => $tech)
        <li data-reveal style="--i:{{ $loop->index }}">
            <a href="{{ url($slug) }}" class="bb-techcard">
                <span class="bb-techcard__icon"><i class="bi {{ $tech['icon'] }}" aria-hidden="true"></i></span>
                <span class="bb-techcard__body">
                    <strong>{{ $tech['name'] }}</strong>
                    <span>{{ $tech['text'] }}</span>
                </span>
                <span class="bb-techcard__arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </li>
    @endforeach
</ul>
