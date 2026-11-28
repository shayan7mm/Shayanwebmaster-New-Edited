<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\nemonekar;
use App\Models\Service;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        // فقط صفحات عمومی و قابل ایندکس (صفحات POST، پنل‌ها و فرم‌های noindex حذف شده‌اند)
        $urls = [
            ['loc' => route('user'), 'lastmod' => null, 'priority' => '1.0'],
            ['loc' => route('services.all'), 'lastmod' => null, 'priority' => '0.9'],
            ['loc' => route('allNemone'), 'lastmod' => null, 'priority' => '0.8'],
            ['loc' => route('blog'), 'lastmod' => null, 'priority' => '0.8'],
            ['loc' => route('contact'), 'lastmod' => null, 'priority' => '0.6'],
            ['loc' => route('customersInfo'), 'lastmod' => null, 'priority' => '0.5'],
        ];

        foreach (Service::whereNotNull('slug')->get() as $service) {
            $urls[] = ['loc' => route('service.show', $service->slug), 'lastmod' => $service->updated_at, 'priority' => '0.8'];
        }

        foreach (BlogPost::where('is_published', 1)->whereNotNull('slug')->latest('published_at')->get() as $post) {
            $urls[] = ['loc' => route('blogDetail', $post->slug), 'lastmod' => $post->updated_at, 'priority' => '0.7'];
        }

        foreach (nemonekar::all() as $item) {
            $urls[] = ['loc' => route('singleNemone', $item->id), 'lastmod' => $item->updated_at, 'priority' => '0.6'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= '  <url>';
            $xml .= '<loc>' . htmlspecialchars($url['loc'], ENT_XML1) . '</loc>';
            if ($url['lastmod']) {
                $xml .= '<lastmod>' . $url['lastmod']->toAtomString() . '</lastmod>';
            }
            $xml .= '<priority>' . $url['priority'] . '</priority>';
            $xml .= "</url>\n";
        }
        $xml .= '</urlset>';

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
