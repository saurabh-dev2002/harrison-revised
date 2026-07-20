<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryVideo extends Model
{
    protected $fillable = [
        'title',
        'description',
        'videos',
        'bgcolor',
        'status',
        'sort_order'
    ];
}
