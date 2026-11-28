<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    
        public function insertComment(Request $request)
        {
            {   $request -> validate([
                'content' => 'required' ,
                'name' => 'required' ,
                'email' => 'required','email',
            ]);
                $comment =new Comment();
                $comment->name = $request->input('name');
                $comment->email = $request->input('email');
                $comment->content = $request->input('content');
                $comment->blog_post_id = $request->input('blog_post_id');
                if(Auth::user())
                $comment->user_id = Auth::user()->id;
                else {
                $comment->user_id = null;
                     }
                 $comment->parent_id = $request->parent_id;
                $comment->is_approved = 0;
                $comment->save();
                 session()->flash('alert', ['type' => 'success', 'message' => 'کامنت شما با موفقیت ثبت شد']);
                return redirect()->back();
            }
        }
        
            public function allcomments()
    {
        $comments = Comment::all();
        $blog = BlogPost::all();
        return view('AdminViews.allcomments' , compact('comments' , 'blog'));
    }

    public function approvedComment(Request $request)
    {
        $request->validate([
            'comment_id' => 'required|exists:comments,id',
            'is_approved' => 'required|in:0,1',
        ]);
    
        $comment = Comment::findOrFail($request->comment_id);
        $comment->is_approved = $request->is_approved;
        $comment->save();
    
        return back()->with('success', 'وضعیت کامنت با موفقیت به‌روزرسانی شد.');
    }

    public function DeleteComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->route('allcomments')->with('success', 'کامنت حذف شد.');
    }
}
