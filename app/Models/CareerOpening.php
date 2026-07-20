<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerOpening extends Model
{
    protected $fillable = [
        'title',
        'description',
        'skills',
        'start',
        'end',
        'status',
        'is_on_accept_application',
        'sort_order'
    ];

    protected $dates = ['start', 'end'];
}
