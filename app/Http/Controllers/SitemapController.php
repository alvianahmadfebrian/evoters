<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('evoters_sitemap_xml', 3600, function () {
            $urls = [];

            $addUrl = function (string $loc, ?string $lastmod = null, string $changefreq = 'weekly', string $priority = '0.7') use (&$urls) {
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => $lastmod,
                    'changefreq' => $changefreq,
                    'priority' => $priority,
                ];
            };

            $nowIso = now()->toAtomString();

            // Core public pages
            $addUrl(url('/'), $nowIso, 'daily', '1.0');
            $addUrl(route('events.list'), $nowIso, 'daily', '0.9');
            $addUrl(route('news.index'), $nowIso, 'daily', '0.8');
            $addUrl(route('about'), $nowIso, 'monthly', '0.7');
            $addUrl(route('faq'), $nowIso, 'monthly', '0.7');
            $addUrl(route('contact'), $nowIso, 'monthly', '0.6');
            $addUrl(route('terms'), $nowIso, 'yearly', '0.4');
            $addUrl(route('refund'), $nowIso, 'yearly', '0.4');

            // Events & Live Results
            $events = Event::with('categories:id,event_id,slug')
                ->whereIn('status', ['active', 'closed'])
                ->orderByDesc('updated_at')
                ->get(['id', 'slug', 'status', 'show_results', 'updated_at']);

            foreach ($events as $event) {
                $lastmod = $event->updated_at ? $event->updated_at->toAtomString() : $nowIso;
                $addUrl(
                    route('event.show', $event->slug),
                    $lastmod,
                    $event->status === 'active' ? 'hourly' : 'weekly',
                    $event->status === 'active' ? '0.9' : '0.7'
                );

                if ($event->show_results === 'always' || ($event->show_results === 'after_closed' && $event->status === 'closed')) {
                    $addUrl(
                        route('event.results', $event->slug),
                        $lastmod,
                        $event->status === 'active' ? 'hourly' : 'weekly',
                        '0.8'
                    );

                    foreach ($event->categories as $cat) {
                        $addUrl(
                            route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $cat->slug]),
                            $lastmod,
                            $event->status === 'active' ? 'hourly' : 'weekly',
                            '0.7'
                        );
                    }
                }
            }

            // Published Articles
            $articles = Article::where('is_published', true)
                ->orderByDesc('updated_at')
                ->get(['slug', 'updated_at']);

            foreach ($articles as $article) {
                $addUrl(
                    route('news.show', $article->slug),
                    $article->updated_at ? $article->updated_at->toAtomString() : $nowIso,
                    'weekly',
                    '0.8'
                );
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];

            foreach ($urls as $u) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . e($u['loc']) . '</loc>';
                if (!empty($u['lastmod'])) {
                    $lines[] = '    <lastmod>' . e($u['lastmod']) . '</lastmod>';
                }
                $lines[] = '    <changefreq>' . e($u['changefreq']) . '</changefreq>';
                $lines[] = '    <priority>' . e($u['priority']) . '</priority>';
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
