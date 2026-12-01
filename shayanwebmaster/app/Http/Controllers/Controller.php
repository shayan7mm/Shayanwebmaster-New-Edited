<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /** قانون اعتبارسنجی مشترک برای همه تصاویر آپلودی */
    protected const IMAGE_RULES = 'image|mimes:jpg,jpeg,png,webp,gif,avif|max:5120';

    /**
     * ذخیره امن تصویر در پوشه img.
     * پسوند از محتوای واقعی فایل تعیین می‌شود، نه از نامی که کاربر فرستاده،
     * تا فایل اجرایی (مثلاً .php) هرگز روی سرور ذخیره نشود.
     */
    protected function storeUploadedImage(UploadedFile $file): string
    {
        $ext = strtolower((string) $file->guessExtension());
        if ($ext === 'jpe') {
            $ext = 'jpg';
        }
        abort_unless(in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], true), 422, 'فرمت فایل مجاز نیست');

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $name = time() . '-' . Str::limit($base, 60, '') . '-' . Str::lower(Str::random(6)) . '.' . $ext;

        $file->move('img', $name);

        return $name;
    }
}
