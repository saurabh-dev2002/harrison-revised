<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'order_id',
        'invoice_no',
        'warehouse_id',
        'warehouse_info',
        'order_info',
        'invoice_info',
        'items',
        'shipping',
        'billing',
        'interstate',
        'subtotal',
        'discount',
        'tax',
        'igst',
        'cgst',
        'sgst',
        'grandtotal',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function order() {

        return $this->belongsTo('App\Models\Order', 'order_id', 'id');
    }
}
