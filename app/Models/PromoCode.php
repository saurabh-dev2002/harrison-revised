<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'title',
        'code_name',
        'discount',
        'status',
        'no_of_times_per_user',
        'coupon_limit',
        'type',
        'up_to',
        'min_cart_amt',
        'additional_condition',
        'start_at',
        'expired_at',
        'other_info'
    ];

    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($code) {
            $code->items()->detach();
        });
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'promo_codes_items')->withTimestamps();
    }
}
