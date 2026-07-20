<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPriceVariation extends Model
{
    protected $fillable = [
        'item_price_id',
        'variation_id',
        'sub_variation_id',
        'price',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function itemPrice()
    {
        return $this->belongsTo(ItemPrice::class, 'item_price_id');
    }

    public function variation()
    {
        return $this->belongsTo(Variation::class);
    }

    public function subVariation()
    {
        return $this->belongsTo(SubVariation::class);
    }
}
