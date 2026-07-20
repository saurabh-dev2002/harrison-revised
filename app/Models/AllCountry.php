<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AllState;

class AllCountry extends Model
{
    protected $fillable = [
        'name',
        'status'
    ];

    public function states() {
        
        return $this->hasMany(AllState::class, 'country_id');
    }
}
