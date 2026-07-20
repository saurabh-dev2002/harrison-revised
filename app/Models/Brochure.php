<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brochure extends Model
{
    protected $fillable = [
        'title',
        'photo',
        'category_id',
        'catalogue',
        'sort_order',
        'is_featured',
        'status',
    ];

    public function category()
    {
    	return $this->belongsTo('App\Models\BrochureCategory');
    }
}
