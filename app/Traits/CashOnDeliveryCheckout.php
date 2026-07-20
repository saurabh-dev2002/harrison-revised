<?php

namespace App\Traits;

use App\{
    Models\Order,
    Models\Setting,
    Models\TrackOrder,
    Helpers\EmailHelper,
    Helpers\PriceHelper,
    Models\Notification,
    Helpers\SmsHelper,
    Helpers\OrderHelper,
};
use App\Models\Item;
use App\Models\PromoCode;
use App\Models\ShippingService;
use App\Models\State;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait CashOnDeliveryCheckout
{
    
    public function cashOnDeliverySubmit($data){
        $data['payment_method'] = 'Cash On Delivery';
        $data['payment_status'] = 'Unpaid';
        $data['order_status'] = 'Pending';

        $order = OrderHelper::place($data);
        Session::put('order_id',$order->id);

        return [
            'status' => true
        ];
    }

}
