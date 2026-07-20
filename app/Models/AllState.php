<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllState extends Model
{
    protected $fillable = [
        'country_id',
        'name',
        'status'
    ];

    public function cities() {

        return $this->hasMany('App\Models\AllCity', 'state_id', 'id');
    }

    public function country()
    {
    	return $this->belongsTo('App\Models\AllCountry', 'country_id', 'id');
    }
}
