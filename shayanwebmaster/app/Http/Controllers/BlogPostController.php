<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class BlogPostController extends Controller
{
    // لیست تمام پست‌ها برای ادمین
    public function adminBlogs()
    {
        $posts = BlogPost::latest()->paginate(10); // دریافت آخرین پست‌ها با صفحه‌بندی
        return view('AdminViews.adminBlogs', compact('posts'));
    }

    
    public function insertBlog(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
        ]);
    
        // ذخیره تصویر شاخص اگر موجود بود
        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $this->storeUploadedImage($request->file('featured_image'));
        }
    
        $slug = $this->makeSlug($request->slug, $request->title);
        $tagsString = $this->normalizeTags($request->tags);

        BlogPost::create([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->content,
            'author_id' => auth()->id(),
            'featured_image' => $imagePath,
            'is_published' => $request->has('is_published'),
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'focus_keyword' => $request->focus_keyword,
            'tags' => $tagsString, // ** ذخیره به شکل صحیح **
            'published_at' => $request->has('is_published') ? now() : null,
        ]);
    
        return redirect()->route('admin')->with('success', 'پست جدید ایجاد شد.');
    }
    
    
    
    

    // نمایش فرم ویرایش پست
    public function editBlog($id)
    {
        $post = BlogPost::findOrFail($id);
        return view('AdminViews.editBlog', compact('post'));
    }

    // بروزرسانی پست در دیتابیس
  public function updateBlog(Request $request)
{
    $request->validate([
        // 'id' => 'required|exists:blogs,id',
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255',
        'content' => 'required',
        'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'meta_title' => 'nullable|string|max:255',
        'meta_description' => 'nullable|string',
        'focus_keyword' => 'nullable|string|max:255',
        'tags' => 'nullable|string',
        'is_published' => 'nullable|boolean',
    ]);

    $post = BlogPost::findOrFail($request->id);

    $post->title = $request->title;
    // اسلاگ فقط وقتی تغییر کرده نرمال می‌شود تا آدرس مقاله‌های قبلی عوض نشود
    if ($request->slug !== $post->slug) {
        $post->slug = $this->makeSlug($request->slug, $request->title, $post->id);
    }
    $post->content = $request->content;
    $post->meta_title = $request->meta_title;
    $post->meta_description = $request->meta_description;
    $post->focus_keyword = $request->focus_keyword;
    $post->tags = $this->normalizeTags($request->tags);
    $post->is_published = $request->has('is_published') ? 1 : 0;
    if ($post->is_published && !$post->published_at) {
        $post->published_at = now();
    }

    // آپلود تصویر شاخص (مثل insert)
   if ($request->hasFile('featured_image')) {
    $imagePath = $this->storeUploadedImage($request->file('featured_image'));
    $post->featured_image = $imagePath; // فقط اسم فایل، بدون img/
}

    $post->save();

    return redirect()->back()->with('success', 'پست با موفقیت ویرایش شد.');
}


    
    
    

    // حذف پست از دیتابیس
    public function deleteBlog($id)
    {
        $post = BlogPost::findOrFail($id);
        $post->delete();

        return redirect()->route('blogs')->with('success', 'پست حذف شد.');
    }

    public function blogs()
    {
        $post = BlogPost::all();
        return view("AdminViews.blogs" , compact('post'));
        
    }

    public function show($slug)
{
    $post = BlogPost::where('slug', $slug)->firstOrFail();
    return view('AdminViews.singleBlogPage', compact('post'));
}


public function filterByTag($tag)
{
    $tag = trim($tag);
    $needle = mb_strtolower($tag);

    // تطبیق دقیق برچسب (نه بخشی از کلمه) و فقط مقاله‌های منتشرشده
    $posts = BlogPost::where('is_published', 1)
        ->where('tags', 'like', '%' . addcslashes($tag, '%_\\') . '%')
        ->latest('published_at')
        ->get()
        ->filter(fn ($post) => in_array($needle, array_map(
            fn ($t) => mb_strtolower(trim($t)),
            preg_split('/[،,]/u', (string) $post->tags)
        ), true))
        ->values();

    abort_if($posts->isEmpty(), 404);

    return view('CustomersViews.blogList', compact('posts', 'tag'));
}

private function makeSlug(?string $value, ?string $title, ?int $ignoreId = null): string
{
    $value = trim((string) ($value ?: $title));

    if (preg_match('/[a-zA-Z]/', $value)) {
        $slug = Str::slug($value);
    } else {
        $slug = preg_replace('/\s+/u', '-', $value);
        $slug = preg_replace('/[^اآبپتثجچحخدذرزسشصضطظعغفقکگلمنوهی0-9-]/u', '', $slug);
    }
    $slug = trim(preg_replace('/-+/', '-', $slug), '-');

    if ($slug === '') {
        $slug = 'post-' . time();
    }

    $base = $slug;
    $i = 2;
    while (BlogPost::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
        $slug = $base . '-' . $i++;
    }

    return $slug;
}

private function normalizeTags(?string $tags): string
{
    $tagsArray = preg_split('/[،,]/u', (string) $tags);
    $tagsArray = array_filter(array_map('trim', $tagsArray));

    return implode(',', array_unique($tagsArray));
}












/*--------------------------this is only for text editor-------------------*/
public function upload(Request $request)
{
    $validator = Validator::make($request->all(), ['upload' => 'required|' . self::IMAGE_RULES]);

    if ($validator->fails()) {
        return response()->json(['uploaded' => 0, 'error' => ['message' => $validator->errors()->first('upload')]], 422);
    }

    $fileName = $this->storeUploadedImage($request->file('upload'));

    return response()->json(['fileName' => $fileName, 'uploaded' => 1, 'url' => asset('img/' . $fileName)]);
}

}
