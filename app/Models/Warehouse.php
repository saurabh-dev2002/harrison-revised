<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'title',
        'address',
        'country',
        'state',
        'city',
        'zipcode',
        'phone',
        'email',
        'gst_no',
        'mr_name',
        'other',
        'status',
    ];
}
