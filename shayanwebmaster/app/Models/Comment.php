<?php

namespace App\Models;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Comment extends Model
{
    use HasFactory;

    // فیلدهایی که اجازه پر شدن دارند
    protected $fillable = ['blog_post_id', 'user_id', 'name', 'email', 'content', 'parent_id', 'is_approved'];

    // ارتباط کامنت با پست وبلاگ (هر کامنت متعلق به یک پست است)
    public function blogPost()
    {
        return $this->belongsTo(BlogPost::class);
    }

    // ارتباط کامنت با کاربر (هر کامنت می‌تواند متعلق به یک کاربر باشد)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // امکان پاسخ به یک کامنت دیگر (ریپلای به کامنت والد)
    public function replies()
{
    return $this->hasMany(Comment::class, 'parent_id')->where('is_approved', 1);
}

public function parent()
{
    return $this->belongsTo(Comment::class, 'parent_id');
}
    

 

}
