<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * Pages listed in the sitemap: [route name, priority, change frequency].
     * Priority is relative importance within this site (1.0 = most important).
     */
    private const PAGES = [
        ['home', 1.0, Url::CHANGE_FREQUENCY_WEEKLY],
        ['services', 0.9, Url::CHANGE_FREQUENCY_MONTHLY],
        ['laravel-development', 0.9, Url::CHANGE_FREQUENCY_MONTHLY],
        ['magento-development', 0.9, Url::CHANGE_FREQUENCY_MONTHLY],
        ['wordpress-development', 0.9, Url::CHANGE_FREQUENCY_MONTHLY],
        ['codeigniter-development', 0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        ['yii-yii2-development', 0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        ['python-development', 0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        ['custom-php-development', 0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        ['portfolio', 0.8, Url::CHANGE_FREQUENCY_MONTHLY],
        ['about', 0.7, Url::CHANGE_FREQUENCY_YEARLY],
        ['contact', 0.7, Url::CHANGE_FREQUENCY_YEARLY],
        ['blog', 0.7, Url::CHANGE_FREQUENCY_WEEKLY],
    ];

    public function index(Request $request)
    {
        $sitemap = Sitemap::create();

        foreach (self::PAGES as [$route, $priority, $frequency]) {
            $sitemap->add(
                Url::create(route($route))
                    ->setPriority($priority)
                    ->setChangeFrequency($frequency)
            );
        }

        // Only published posts (status 0), the same ones the blog shows
        $posts = Post::where('status', 0)->orderByDesc('created_at')->get(['slug', 'created_at', 'updated_at']);

        foreach ($posts as $post) {
            $sitemap->add(
                Url::create(route('blogsingle', $post->slug))
                    ->setLastModificationDate($post->updated_at ?? $post->created_at)
                    ->setPriority(0.6)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }

        // Served as XML (not text/html), as search engines expect
        return $sitemap->toResponse($request);
    }
}
