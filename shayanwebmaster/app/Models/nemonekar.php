<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class nemonekar extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'describtion',
        'image',
        'service_id'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function images()
    {
        return $this->hasMany(
            MultiImage::class,
            'nemonekar_id'
        );
    }
}