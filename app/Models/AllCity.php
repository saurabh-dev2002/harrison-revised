<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllCity extends Model
{
    protected $fillable = [
        'state_id',
        'name',
        'status'
    ];

    public function state()
    {
    	return $this->belongsTo('App\Models\AllState', 'state_id', 'id');
    }
}
