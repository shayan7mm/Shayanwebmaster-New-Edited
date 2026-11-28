<?php


namespace App\Models;



use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Morilog\Jalali\Jalalian;

class BlogPost extends Model
{
    use HasFactory;

    // فیلدهایی که اجازه پر شدن دارند
    protected $fillable = [
        'title', 'slug', 'content', 'author_id', 'featured_image', 'published_at',
        'is_published', 'meta_title', 'meta_description', 'focus_keyword', 'tags'
    ];

    // ارتباط با جدول کاربران (یک نویسنده برای هر پست)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // ارتباط با کامنت‌ها (هر پست می‌تواند چندین کامنت داشته باشد)
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // تابعی برای نمایش تاریخ شمسی
    public function getJalaliCreatedAtAttribute()
    {
        return Jalalian::fromDateTime($this->created_at)->format('Y/m/d H:i');
    }
}
