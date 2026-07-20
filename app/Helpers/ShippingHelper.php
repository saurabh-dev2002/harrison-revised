<?php

namespace App\Helpers;

use App\Models\ShippingService;
use Illuminate\Support\Facades\Session;

class ShippingHelper
{


    public static function shippingCharge($cart_total) {
        $shipping = [];
        $shippingCharges = 0;

        if (Session::has('cart')) {
            if(ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->exists()){
                $shippingCondition = ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->first();
                $shippingCharges = ShippingService::whereStatus(1)->where('id','!=',1)->first();

                if($cart_total >= $shippingCondition->minimum_price) {
                    if($shippingCharges) {

                        if($shippingCharges->postpaid_above_charge > 0) {
                            $shippingCharges->prepaid_charge = 0;
                            $shippingCharges->price = $shippingCharges->postpaid_above_charge;

                        } else if($shippingCharges->postpaid_above_charge > 0) {
                            $shippingCharges->prepaid_charge = 0;
                            $shippingCharges->price = $shippingCharges->postpaid_above_charge;
                        }

                    } else {

                        $shippingCharges = $shippingCondition;

                    }

                }else{
                    if($shippingCharges) {
                        if($cart_total >= $shippingCondition->minimum_price) {
                            if($shippingCharges->postpaid_above_charge > 0) {
                                $shippingCharges->prepaid_charge = $shippingCharges->price;
                                $shippingCharges->price = $shippingCharges->postpaid_above_charge;
                            }
                        } else if($cart_total < $shippingCondition->minimum_price) {
                            if($shippingCharges->postpaid_bellow_charge > 0) {
                                $shippingCharges->prepaid_charge = $shippingCharges->price;
                                $shippingCharges->price = $shippingCharges->postpaid_bellow_charge;
                            }
                        }
                    }

                }
            }

            if(!$shippingCharges && Session::has('shipping_address')){
                $shipping_state = Session::get('shipping_address')['ship_state'];
                
                if($shipping_state != "Delhi") {$shipping_state = "Outside Delhi";}
                $shippingCharges = ShippingService::whereStatus(1)->where('title','=',$shipping_state)->first();
            }

            $shipping = $shippingCharges;

        }

        return $shipping;
    }


}
