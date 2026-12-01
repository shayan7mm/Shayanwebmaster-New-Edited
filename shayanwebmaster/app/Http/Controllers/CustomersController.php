<?php

namespace App\Http\Controllers;

use App\Models\answers;
use App\Models\ContactToUs;
use App\Models\MultiImage;
use App\Models\Question;
use App\Models\nemonekar;
use App\Models\option;
use App\Models\SecondUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomersController extends Controller
{
    public function customersInfo()
    {
        return view('CustomersViews.MoneyMaking');
    }

 

    public function question()
{
    // گرفتن آیدی کاربر فعلی
    $userId = auth()->user()->id;

    // چک کردن اینکه آیا رکوردی با user_id کاربر فعلی وجود دارد
    $answered = Question::where('user_id', $userId)->exists();

    if ($answered) {
        // اگر کاربر قبلاً سوالات را پاسخ داده باشد، به صفحه اصلی یا هر صفحه دیگری ریدایرکت شود
        return redirect()->route('user'); // به جای 'home' نام روت مورد نظر خود را وارد کنید
    }

    // اگر کاربر قبلاً سوالات را پاسخ نداده باشد، صفحه سوالات را نمایش دهد
    $questions = Question::all();
    return view('CustomersViews.QuestionCustomer', compact('questions'));
}




    public function coworking()
    {
        return view('CustomersViews.coworking');
    }

    public function answers(Request $request)
    {
            
            $request->input('business_type');
            $request->input('website');
            $request->input('logo');
            $request->input('instagram');
            $request->input('phisical_ad');
            $request->input('virtual_ad');
            $request->input('professional_sales');
            $request->input('coaching');
            $request->input('seo');
            $request->input('phone');
            $request->input('decribtion');
           
            $question =new question();

            $question->user_id = Auth::user()->id;
            $question->user_name = Auth::user()->name;
            $question->business_type = $request->business_type;
            $question->website = $request->website;
            $question->logo = $request->logo;
            $question->instagram = $request->instagram;
            $question->phisical_ad = $request->phisical_ad;
            $question->virtual_ad = $request->virtual_ad;
            $question->professional_sales = $request->professional_sales;
            $question->coaching = $request->coaching;
            $question->seo = $request->seo;
            $question->phone = $request->phone;
            $question->decribtion = $request->decribtion;
            
            $question->save();
            return redirect(route('profile'))->with('success' , 'تحلیل شما در حال انجام است');
        }

        public function profile()
        {
            // فقط اطلاعات همین کاربر خوانده می‌شود
            $question = Question::where('user_id', Auth::id())->get();
            $secondUser = SecondUser::where('user_id', Auth::id())->get();
            return view('CustomersViews.profile', ['question' => $question, 'secondUser' => $secondUser]);
        }

   
        public function codeMaking(Request $request)
        {
            
           $secondUser = SecondUser::where('user_id','=',Auth::user()->id)->first();
           if($secondUser)
           return redirect(route('profile'));
        else
        {

            $user_id = $request->user()->id;
            $question_id = Question::where('user_id', $user_id)->pluck('id')->first();
        
            if (!$question_id) {
                $question_id = null;
            }
        
            $code = substr(time(), -4) . mt_rand(1000, 9999);
            $wallet = null;
        
            $secondUser = new SecondUser();
        
            $secondUser->user_id = $user_id;
            $secondUser->question_id = $question_id;
            $secondUser->code = $code;
            $secondUser->wallet = $wallet;
        
            $secondUser->save();
        
            return redirect()->back();
        }
    }    

    public function sefaresh()
    {
     
        return view("CustomersViews.sefaresh");
    }

    public function answersPannel()
    {
        $question = Question::where('user_id', Auth::id())->first();

        // کاربری که هنوز پرسشنامه را پر نکرده به صفحه پرسشنامه هدایت می‌شود
        if (!$question) {
            return redirect()->route('question')->with('success', 'ابتدا پرسشنامه تحلیل کسب و کار را تکمیل کنید');
        }

        $answers = answers::where('question_id', $question->id)->get();
       
        return view('CustomersViews.answersPannel' , ['question' => $question , 'answers' => $answers] );
    }
    
}
