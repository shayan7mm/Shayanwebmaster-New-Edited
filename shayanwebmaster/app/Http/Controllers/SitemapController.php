<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\BlogPost; // مدل مقالات
use App\Models\Nemonekar; // مدل نمونه‌کارها (اگر داری)

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            url('/'),
            url('/contactToUs'),
            url('/blog'),
            url('/customerInfo'),
            url('/sefaresh'),
            url('/allNemone'),
        ];

        // اضافه کردن مقالات از دیتابیس
        $posts = BlogPost::latest()->get();
        foreach ($posts as $post) {
            $urls[] = url('/blog/blogDetail/' . $post->slug);
        }

        // اضافه کردن نمونه‌کارها از دیتابیس (در صورتی که مدلش رو داشته باشی)
        if (class_exists('App\Models\Nemonekar')) {
            $nemonehkarha = Nemonekar::all();
            foreach ($nemonehkarha as $nemone) {
                $urls[] = url('/singleNemone/' . $nemone->id);
            }
        }

        // تولید سایت مپ XML
        $sitemapContent = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemapContent .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $sitemapContent .= '<url>';
            $sitemapContent .= '<loc>' . htmlspecialchars($url) . '</loc>';
            $sitemapContent .= '<lastmod>' . date('Y-m-d') . '</lastmod>';
            $sitemapContent .= '<changefreq>weekly</changefreq>';
            $sitemapContent .= '<priority>0.8</priority>';
            $sitemapContent .= '</url>';
        }

        $sitemapContent .= '</urlset>';

        return Response::make($sitemapContent, 200, ['Content-Type' => 'application/xml']);
    }
}
