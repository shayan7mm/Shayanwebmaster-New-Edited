<?php

namespace App\Observers;

use App\Models\BlogPost;
use Illuminate\Support\Facades\Http;

class PostObserver
{
    public function created(BlogPost $post)
    {
        // اطلاع دادن به گوگل که سایت مپ آپدیت شده
        Http::get('https://www.google.com/ping?sitemap=' . url('/sitemap.xml'));
    }
}
