<?php

namespace App\Models;

use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Model;

class ItemPrice extends Model
{
    protected $fillable = [
        'item_id',
        'price',
    ];

    public function variation()
    {
        return $this->belongsTo(Variation::class);
    }

    public function subVariation()
    {
        return $this->belongsTo(SubVariation::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function priceVariations()
    {
        return $this->hasMany(ItemPriceVariation::class, 'item_price_id');
    }
}
