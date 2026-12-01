<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\answers;
use App\Models\BlogPost;
use App\Models\Comment;
use App\Models\ContactToUs;
use App\Models\nemonekar;
use App\Models\option;
use App\Models\Question;
use App\Models\SecondUser;
use App\Models\sefaresh;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        $options = option::all();

        $stats = [
            ['route' => 'services', 'icon' => 'fa-layer-group', 'label' => 'خدمات', 'value' => Service::count()],
            ['route' => 'nemonekar', 'icon' => 'fa-briefcase', 'label' => 'نمونه کارها', 'value' => nemonekar::count(), 'tone' => 'accent'],
            ['route' => 'blogs', 'icon' => 'fa-newspaper', 'label' => 'مقالات منتشرشده', 'value' => BlogPost::where('is_published', 1)->count(), 'tone' => 'success'],
            ['route' => 'allcomments', 'icon' => 'fa-comments', 'label' => 'کامنت در انتظار تایید', 'value' => Comment::where('is_approved', 0)->count(), 'tone' => 'warning'],
            ['route' => 'orders', 'icon' => 'fa-cart-shopping', 'label' => 'سفارشات', 'value' => sefaresh::count()],
            ['route' => 'contactUs', 'icon' => 'fa-envelope-open-text', 'label' => 'پیام‌های کاربران', 'value' => ContactToUs::count(), 'tone' => 'accent'],
            ['route' => 'adminAnswers', 'icon' => 'fa-chart-line', 'label' => 'تحلیل بدون پاسخ', 'value' => Question::whereNotIn('id', answers::pluck('question_id'))->count(), 'tone' => 'warning'],
            ['route' => 'users', 'icon' => 'fa-users', 'label' => 'کاربران', 'value' => User::count(), 'tone' => 'success'],
        ];

        return view("AdminViews.admin", ['options' => $options, 'stats' => $stats]);
    }

    public function contactUs()
    {
        $contactUs =ContactToUs ::all();
        return view("AdminViews.contactUs" , ['contactUs' => $contactUs]);
    }

    public function deleteContact($id)
    {
        ContactToUs::findOrFail($id)->delete();
        return redirect(route('contactUs')); 

    }

    public function editOptions($id)
    {
       $options = option::findOrFail($id);
        return view("AdminViews.editOptions" , ['options' => $options]);
    }

    public function updateOptions(Request $request)
    {
        $request->validate([
            'profileImage' => 'nullable|' . self::IMAGE_RULES,
            'secondImage' => 'nullable|' . self::IMAGE_RULES,
        ]);

        $options = option::findOrFail($request->id);

       
        if($request->profileImage)
        {
        $path = $this->storeUploadedImage($request->file('profileImage')); 
        $options->profileImage = $path;
        }
        if($request->secondImage)
        {
        $path = $this->storeUploadedImage($request->file('secondImage')); 
        $options->secondImage = $path;
        }


        $options->email = $request->email;
        $options->address = $request->address;
        $options->phone = $request->phone;
      
        
       
        $options->update();
        return redirect(route('admin')); 
    }

    public function nemonekar()
    {
        $nemonekars = nemonekar ::all();
        return view("AdminViews.nemonekar" , ['nemonekars' => $nemonekars]);
    }

  public function addNemonekar()
{
    $nemonekars = nemonekar::all();

    $services = Service::all();

    return view(
        "AdminViews.addNemonekar",
        [
            'nemonekars' => $nemonekars,
            'services' => $services
        ]
    );
}

    public function insertNemonekar(Request $request)
    {   $request -> validate([
        'title' => 'required|string|min:3',
        'image' => 'required|' . self::IMAGE_RULES,
    ]);
        $title = $request->input('title');
        $describtion = $request->input('describtion');
        $image = $this->storeUploadedImage($request->file('image'));
        
        $nemonekars = new nemonekar();
        $nemonekars->title=$title;
        $nemonekars->slug = Str::slug($title.'-'.time());
        $nemonekars->describtion=$describtion;
        $nemonekars->image=$image;
        $nemonekars->service_id = $request->service_id;
       

        $nemonekars->save();
        return redirect(route('nemonekar'));
    }

    public function deleteNemonekar($id)
    {
        $nemonekars = nemonekar::findOrFail($id);
        $img = 'img/'.$nemonekars->image;
        if(file_exists($img))
        {
            unlink($img);
        }
        $nemonekars->delete();
        return redirect()->back();
    }

    
    public function editNemonekar($id)
    {
       $nemonekars = nemonekar::findOrFail($id);
       $services = Service::all();

return view(
    "AdminViews.editNemonekar",
    [
        'nemonekars' => $nemonekars,
        'services' => $services
    ]
);
    }

    public function updateNemonekar(Request $request)
    {
        $request->validate([
            'image' => 'nullable|' . self::IMAGE_RULES,
        ]);

        $nemonekars = nemonekar::findOrFail($request->id);

       
        $nemonekars->title = $request->title;
        $nemonekars->describtion = $request->describtion;
        $nemonekars->service_id = $request->service_id;
        $nemonekars->slug = Str::slug($request->title.'-'.$nemonekars->id);
        if($request->image)
        {
            $img = 'img/'.$nemonekars->image;
            if(file_exists($img))
            {
            unlink($img);
            }
        $path = $this->storeUploadedImage($request->file('image')); 
        $nemonekars->image = $path;
        }
        
        $nemonekars->update();
        return redirect(route('nemonekar')); 
    }
    
    public function orders()
    {
        $sefaresh = sefaresh::all();
        $second = SecondUser::all();
        $user = User::all();
        return view('AdminViews.orders' , ['sefaresh' => $sefaresh , 'second' => $second , 'user' => $user]);
    }

    
    public function deleteSefaresh($id)
    {
        sefaresh::findOrFail($id)->delete();
        return redirect(route('orders')); 
    }

    public function users()
    {
    
        $second = SecondUser::all();
        $user = User::all();
        $sefaresh = sefaresh::all();
        return view('AdminViews.users' , ['second' => $second , 'second' => $second , 'user' => $user , 'sefaresh' => $sefaresh]);
    }

    
    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return redirect(route('users')); 
    }
   
    public function adminAnswers()
    {
        
        $question = Question::all();
    
      
        $userIds = $question->pluck('user_id')->unique();  
        $users = User::whereIn('id', $userIds)->get();    
        $answers = answers::all(); 
    
        // ارسال داده‌ها به ویو
        return view('AdminViews.answersAdmin', ['question' => $question, 'users' => $users , 'answers' => $answers]);
    }

    public function answerToClient($id)
    {

        $question = Question::findOrFail($id);
        
        return view("AdminViews.AnswerToClient" , ['question' => $question ]);
    }

    public function DeleteAnswersToClient($id)
    {

        Question::findOrFail($id)->delete();
        return redirect(route('adminAnswers'));
    }

    public function insertAnswer(Request $request)
    {
        $request->input('answer');
        $request->input('question_id');
       
       
        $answer =new answers();

        $answer->answer = $request->answer;
        $answer->question_id = $request->question_id;
        $answer->situation = "تکمیل شد";
        
        
        $answer->save();
            
        return redirect(route('adminAnswers'));
    }

    public function services()
{
    $services = Service::latest()->get();

    return view(
        'AdminViews.services',
        compact('services')
    );
}

public function addService()
{
    return view('AdminViews.addService');
}

public function insertService(Request $request)
{
    $request->validate([
        'title' => 'required|min:3',
        'image' => 'required|' . self::IMAGE_RULES
    ]);

    $image = $this->storeUploadedImage($request->file('image'));

    Service::create([
        'title' => $request->title,
        'slug' => Str::slug($request->title),
        'description' => $request->description,
        'image' => $image
    ]);

    return redirect(route('services'));
}

public function deleteService($id)
{
    $service = Service::findOrFail($id);

    if($service->image)
    {
        $img = 'img/'.$service->image;

        if(file_exists($img))
        {
            unlink($img);
        }
    }

    $service->delete();

    return redirect()->back();
}

public function editService($id)
{
    $service = Service::findOrFail($id);

    return view(
        'AdminViews.editService',
        compact('service')
    );
}

public function updateService(Request $request)
{
        $request->validate([
            'image' => 'nullable|' . self::IMAGE_RULES,
        ]);
    $service = Service::findOrFail($request->id);

    $service->title = $request->title;
    $service->description = $request->description;

    $service->slug = Str::slug($request->title);

    if($request->image)
    {
        $old = 'img/'.$service->image;

        if(file_exists($old))
        {
            unlink($old);
        }

        $image = $this->storeUploadedImage($request->file('image'));

        $service->image = $image;
    }

    $service->save();

    return redirect(route('services'));
}

  

   
}
