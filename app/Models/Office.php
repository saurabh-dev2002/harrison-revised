<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    protected $fillable = [
        'title',
        'address',
        'phone',
        'email',
        'other',
        'is_featured',
        'sort_order',
        'status',
    ];
}
