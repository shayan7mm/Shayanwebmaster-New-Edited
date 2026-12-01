<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Comment;
use App\Models\ContactToUs;
use App\Models\MultiImage;
use App\Models\nemonekar;
use App\Models\option;
use App\Models\sefaresh;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function user()
    {
        $options = option::all();
       $nemonekars = nemonekar::orderBy('created_at', 'desc')->take(6)->get();
        $multyImages = MultiImage::all();
        $post = BlogPost::where('is_published', 1)->latest('published_at')->take(3)->get();
        $services = Service::all();
        return view('index' , ['options' => $options , 'nemonekars' => $nemonekars ,'services' => $services, 'multyImages' => $multyImages , 'post' => $post]);
    }

   public function contactToUs(Request $request)
{
    $request->validate([
        'name' => 'required|string|min:3',
        'PhoneNumber' => 'required|string|max:20',
        'email' => 'required|email',
        'subject' => 'required|string',
        'message' => 'required|string|min:10',
    ], [
        'name.required' => 'لطفاً نام خود را وارد کنید',
        'name.min' => 'نام باید حداقل 3 کاراکتر باشد',
        'PhoneNumber.required' => 'لطفاً شماره تماس را وارد کنید',
        'email.required' => 'لطفاً ایمیل را وارد کنید',
        'email.email' => 'فرمت ایمیل صحیح نیست',
        'subject.required' => 'لطفاً موضوع را انتخاب کنید',
        'message.required' => 'لطفاً پیام را وارد کنید',
        'message.min' => 'پیام باید حداقل 10 کاراکتر باشد',
    ]);
    
    $ContacToUs = new ContactToUs();
    $ContacToUs->name = $request->name;
    $ContacToUs->email = $request->email;
    $ContacToUs->PhoneNumber = $request->PhoneNumber;
    $ContacToUs->subject = $request->subject;
    $ContacToUs->message = $request->message;
    $ContacToUs->save();
    
    return redirect()->back()->with('success', 'پیام شما با موفقیت ارسال شد');
}


    public function sabtSefaresh(Request $request)
    {
        {   $request -> validate([
            'phone' => 'required' ,
        ]);
        
            $request->input('logo_design');
            $request->input('coding');
            $request->input('graphic_design');
            $request->input('wordpress');
            $request->input('seo');
            $request->input('instagram');
            $request->input('digital_package');
            $request->input('presentor_code');
            $request->input('phone');
            $request->input('describtion');
           
            $sefaresh =new sefaresh();
            
            $sefaresh->logo_design = $request->logo_design;
            $sefaresh->coding = $request->coding;
            $sefaresh->graphic_design = $request->graphic_design;
            $sefaresh->wordpress = $request->wordpress;
            $sefaresh->seo = $request->seo;
            $sefaresh->instagram = $request->instagram;
            $sefaresh->digital_package = $request->digital_package;
            $sefaresh->presentor_code = $request->presentor_code;
            $sefaresh->phone = $request->phone;
            $sefaresh->describtion = $request->describtion;
            
            $sefaresh->save();
             
             session()->flash('alert', ['type' => 'success', 'message' => 'سفارش شما با موفقیت ثبت شد']);
            return redirect(route('sefaresh'));
        }
    }

   public function allNemone()
{
    $nemone = nemonekar::all();  // نمونه کارها
    $services = nemonekar::all(); // همین الان از همین مدل استفاده کن
    
    return view("CustomersViews.allNemone", compact('nemone', 'services'));
}

    public function singleNemone($id)
    {
        $nemone = nemonekar::findOrFail($id);
        $multyImages = MultiImage::where('nemonekar_id', $nemone->id)->get();
        return view("CustomersViews.singleNemone" , compact('nemone' , 'multyImages'));
    }

    public function blog()
    {
        $post = BlogPost::where('is_published', 1)->orderBy('published_at', 'desc')->get();


        return view('CustomersViews.blog', compact('post'));
    }

    public function blogDetail($slug)
    {
        // مقاله‌های منتشرنشده برای عموم قابل مشاهده نیستند
        $published = fn () => BlogPost::where('is_published', 1);

        $post = $published()->where('slug', $slug)->firstOrFail();

        $lastPost = $published()->latest('published_at')->take(3)->get();

        $comments = Comment::where('blog_post_id', $post->id)
            ->where('is_approved', 1)
            ->whereNull('parent_id')
            ->with('replies.replies')
            ->get();

        $previous = $published()->where('id', '<', $post->id)->orderBy('id', 'desc')->first()
            ?? $published()->orderBy('id', 'desc')->first();

        $next = $published()->where('id', '>', $post->id)->orderBy('id')->first()
            ?? $published()->orderBy('id')->first();

        $relatedPosts = $published()->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view(
            'CustomersViews.blogDetail',
            compact('post', 'lastPost', 'previous', 'next', 'comments', 'relatedPosts')
        );
    }

   public function serviceShow($slug)
{
    $service = Service::where('slug',$slug)->firstOrFail();

    $nemonekars = nemonekar::where('service_id',$service->id)
                    ->latest()
                    ->take(12)
                    ->get();

    return view(
        'CustomersViews.service-show',
        compact('service','nemonekars')
    );
}

public function allServices()
{
    $services = Service::latest()->get();

    return view('CustomersViews.services',compact('services'));
}
     

public function contact()
{
    return View('CustomersViews.Contact');
}

    

}
