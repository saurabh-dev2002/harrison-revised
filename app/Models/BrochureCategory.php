<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureCategory extends Model
{
    protected $fillable = [
        'title',
        'detail',
        'sort_order',
        'is_featured',
        'status',
    ];

    public function brochures()
    {
        return $this->hasMany('App\Models\Brochure','category_id');
    }
}
