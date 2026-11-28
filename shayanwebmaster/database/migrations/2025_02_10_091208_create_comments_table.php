<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateCommentsTable extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id(); // کلید اصلی
            $table->foreignId('blog_post_id')->constrained()->onDelete('cascade'); // اتصال کامنت به پست وبلاگ
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // کاربری که کامنت را گذاشته
            $table->string('name')->nullable(); // نام کاربر (در صورت عدم ثبت‌نام)
            $table->string('email')->nullable(); // ایمیل کاربر
            $table->text('content'); // متن کامنت
            $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade'); // ریپلای به کامنت دیگر
            $table->boolean('is_approved')->default(false); // وضعیت تایید ادمین
            $table->timestamps(); // تاریخ ایجاد و بروزرسانی
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments'); // حذف جدول در صورت نیاز
    }
}
