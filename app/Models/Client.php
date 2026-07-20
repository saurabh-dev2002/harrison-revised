<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'title',
        'photo',
        'sort_order',
        'is_featured',
        'status',
    ];
}
