<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title',
        'logo',
        'photo',
        'link',
        'details',
        'section',
        'sort_order',
        'mobile_photo',
    ];

    public $timestamps = false;
}
