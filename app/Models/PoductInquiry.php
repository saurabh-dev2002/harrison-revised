<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoductInquiry extends Model
{
    protected $fillable = [
        'item_id',
        'name',
        'phone',
        'email',
        'message',
        'address',
        'city',
        'state',
        'country',
        'item'
    ];
}
