<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flashnews extends Model
{
    protected $fillable = [
        'title',
        'text',
        'url',
        'status',
    ];
}
