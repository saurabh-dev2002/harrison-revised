<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubVariation extends Model
{
    protected $fillable = ['variation_id', 'name', 'status'];

    public function variation()
    {
        return $this->belongsTo(Variation::class);
    }
}
