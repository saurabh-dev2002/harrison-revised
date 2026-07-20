<?php
namespace App\Helpers;

use App\{
    Models\Order,
    Models\Setting,
    Models\TrackOrder,
    Models\Notification,
    Models\Item,
    Models\ShippingService,
    Models\PromoCode,
    Models\AllCountry,

    Helpers\EmailHelper,
    Helpers\PriceHelper,
    Helpers\SmsHelper,
    Helpers\ShippingHelper,
};

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class OrderHelper {

    public static function place($data)
    {
        
        try {
                $date = date('dmy');
                $lastOrder = Order::latest()->where('transaction_number', 'like' , "$date%")->first();
                
                if(!empty($lastOrder)) {
                    $number = explode('H', $lastOrder->transaction_number);
                    $incremented_no = $number[1]+1;
                    $transaction_number = $date.'H'.$incremented_no;
                } else {
                    $transaction_number = $date.'H1';
                }
            
                $user = Auth::user();
                $setting = Setting::first();
                $cart = Session::get('cart');
                $total_tax = 0;
                $cart_total = 0;
                $total = 0;
                $option_price = 0;
                foreach($cart as $key => $item){
        
                    $total += $item['main_price'] * $item['qty'];
                    $option_price += $item['attribute_price'];
                    $cart_total = $total + $option_price;
                    $item = Item::findOrFail($key);
                    if($item->tax){
                        $total_tax += $item::taxCalculate($item);
                    }
                }
                $shipping = ShippingHelper::shippingCharge($cart_total);

                // if($data['payment_method'] != 'Cash On Delivery') {
                //     $shipping->price = $shipping->prepaid_charge;
                // }
                
                $discount = [];
                if(Session::has('coupon')){
                    $discount = Session::get('coupon');
                }

                $grand_total = ($cart_total + ($shipping?$shipping->price:0)) + $total_tax;
                $grand_total = $grand_total - ($discount ? $discount['discount'] : 0);
                $grand_total += PriceHelper::StatePrce($data['state_id'],$cart_total);
                $total_amount = PriceHelper::setConvertPrice($grand_total);
                $orderData['state'] =  $data['state_id'] ? json_encode(State::findOrFail($data['state_id']),true) : null;
                $orderData['cart'] = json_encode($cart,true);
                $orderData['discount'] = json_encode($discount,true);
                $orderData['shipping'] = json_encode($shipping,true);
                $orderData['tax'] = $total_tax;
                $orderData['state_price'] = PriceHelper::StatePrce($data['state_id'],$cart_total);
                $orderData['shipping_info'] = json_encode(Session::get('shipping_address'),true);
                $orderData['billing_info'] = json_encode(Session::get('billing_address'),true);
                $orderData['payment_method'] =  $data['payment_method'];
                $orderData['user_id'] = isset($user) ? $user->id : 0;
                // $orderData['transaction_number'] = Str::random(10);
                $orderData['transaction_number'] = $transaction_number;
                $orderData['currency_sign'] = PriceHelper::setCurrencySign();
                $orderData['currency_value'] = PriceHelper::setCurrencyValue();
                $orderData['payment_status'] = $data['payment_status'];

                if(isset($data['txn_id']) && !empty($data['txn_id'])) {
                    $orderData['txnid'] = $data['txn_id'];
                }
                if(isset($data['charge_id']) && !empty($data['charge_id'])) {
                    $orderData['charge_id'] = $data['charge_id'];
                }
                $orderData['order_status'] = $data['order_status'];

                $items = [];
                foreach ($cart as $key => $item) {
                    $items[] = $item['item_id'];
                }
                $orderData['items_id'] = implode(',', $items);
                $orderData['user_email'] = EmailHelper::getEmail()??null;
                
                $order = Order::create($orderData);

                TrackOrder::create([
                    'title' => 'Pending',
                    'order_id' => $order->id,
                ]);
                
                Notification::create([
                    'order_id' => $order->id
                ]);
        
                /*
                $emailData = [
                    'to' => EmailHelper::getEmail(),
                    'type' => "Order",
                    'user_name' => isset($user) ? $user->displayName() : Session::get('billing_address')['bill_first_name'],
                    'order_cost' => $total_amount,
                    'transaction_number' => $order->transaction_number,
                    'site_title' => Setting::first()->title,
                ];
        
                $email = new EmailHelper();
                $email->sendTemplateMail($emailData);
                */

                if($discount){	
                    $coupon_id = $discount['code']['id'];	
                    $get_coupon = PromoCode::findOrFail($coupon_id);	
                    $get_coupon->limit -= 1;	
                    $get_coupon->update();	
                }

                if($setting->is_twilio == 1){
                    // message
                    $sms = new SmsHelper();
                    $user_number = json_decode($order->billing_info,true)['bill_phone'];
                    if($user_number){
                        $sms->SendSms($user_number,"'purchase'",$order->transaction_number);
                    }
                }

                return $order;

        } catch (\Throwable $th) {
            throw $th;
        }
      

       
    }

    public static function items($id)	
    {	
        $order = Order::find($id);
        if($order) {	
            $cart = json_decode($order->cart);	
            return $cart;	
        }	
        return null;	
    }

    public static function getAllCountries() {
        $countries = AllCountry::whereStatus('1')->orderBy('name', 'ASC')->get();

        return $countries;
    }
}