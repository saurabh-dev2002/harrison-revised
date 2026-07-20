<?php

namespace App\Http\Controllers\Front;

use App\{
    Models\Order,
    Models\PaymentSetting,
    Traits\StripeCheckout,
    Traits\MollieCheckout,
    Traits\PaypalCheckout,
    Traits\PaystackCheckout,
    Http\Controllers\Controller,
    Http\Requests\PaymentRequest,
    Traits\CashOnDeliveryCheckout,
    Traits\BankCheckout,
    Helpers\EmailHelper,
    Helpers\OrderHelper,
};
use App\Helpers\PriceHelper;
use App\Helpers\SmsHelper;
use App\Models\Currency;
use App\Models\Item;
use App\Models\Setting;
use App\Models\ShippingService;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Mollie\Laravel\Facades\Mollie;

class CheckoutController extends Controller
{

    use StripeCheckout {
        StripeCheckout::__construct as private __stripeConstruct;
    }
    use PaypalCheckout {
        PaypalCheckout::__construct as private __paypalConstruct;
    }
    use MollieCheckout {
        MollieCheckout::__construct as private __MollieConstruct;
    }

    use BankCheckout;
    use PaystackCheckout;
    use CashOnDeliveryCheckout;

    public function __construct()
    {
        $setting = Setting::first();
        if($setting->is_guest_checkout != 1){
            $this->middleware('auth');
        }
        $this->__stripeConstruct();
        $this->__paypalConstruct();
    }

	public function ship_address()
	{
        if (!Session::has('cart')) {
            return redirect(route('front.cart'));
        }
        $data['user'] = Auth::user() ? Auth::user() : null;
        $cart = Session::get('cart');
        $total_tax = 0;
        $cart_total = 0;
        $total = 0;
        foreach($cart as $key => $item){

            $total += ($item['main_price'] + $item['attribute_price']) * $item['qty'];
            $cart_total = $total;
            $item = Item::findOrFail($key);
            if($item->tax){
                $total_tax += $item::taxCalculate($item);
            }
        }

        $shipping = [];
        if(ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->exists()){
            $shipping = ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->first();
            if($cart_total >= $shipping->minimum_price){
                $shipping = $shipping;
            }else{
                $shipping = [];
            }
        }

        if(!$shipping){
            $shipping = ShippingService::whereStatus(1)->where('id','!=',1)->first();
        }
        $discount = [];
        if(Session::has('coupon')){
            $discount = Session::get('coupon');
        }

        //$grand_total = ($cart_total + ($shipping?$shipping->price:0)) + $total_tax;
        // $grand_total = ($cart_total + 0) + $total_tax;
        $grand_total = ($cart_total + 0) + 0;
        $grand_total = $grand_total - ($discount ? $discount['discount'] : 0);
        $state_tax = Auth::check() && Auth::user()->state_id ? Auth::user()->state->price : 0;
        $total_amount = $grand_total + $state_tax;

        $data['cart'] = $cart;
        $data['cart_total'] = $cart_total;
        $data['grand_total'] = $total_amount;
        $data['discount'] = $discount;
        $data['shipping'] = 0;
        $data['tax'] = $total_tax;
        $data['payments'] = PaymentSetting::whereStatus(1)->get();
        return view('front.checkout.billing',$data);

    }



    public function billingStore(Request $request)
    {
        $request->validate([
            'bill_first_name' => 'required|string|max:50',
            'bill_email' => 'required|email|max:50',
            'bill_phone' => 'required|regex:/[0-9]{9}/|min:8|max:12',
            'bill_address1' => 'required|max:200',
            'bill_zip' => 'required|digits:6',
            'bill_city' => 'required|max:100',
            'bill_state' => 'required|max:50',
            'bill_country' => 'required|max:100',
        ]);

        if($request->same_ship_address){
            Session::put('billing_address',$request->all());

            Session::put('bill_and_ship_is_same', true);

            if(PriceHelper::CheckDigital()){
                $shipping = [
                    "ship_first_name" => $request->bill_first_name,
                    "ship_last_name" => $request->bill_last_name,
                    "ship_email" => $request->bill_email,
                    "ship_phone" => $request->bill_phone,
                    "ship_company" => $request->bill_company,
                    "ship_address1" => $request->bill_address1,
                    "ship_address2" => $request->bill_address2,
                    "ship_zip" => $request->bill_zip,
                    "ship_city" => $request->bill_city,
                    "ship_state" => $request->bill_state,
                    "ship_country" => $request->bill_country,
                ];
            }else{
                $shipping = [
                    "ship_first_name" => $request->bill_first_name,
                    "ship_last_name" => $request->bill_last_name,
                    "ship_email" => $request->bill_email,
                    "ship_phone" => $request->bill_phone,
                ];
            }
            Session::put('shipping_address',$shipping);
        }else{
            Session::put('billing_address',$request->all());
            //Session::forget('shipping_address');
            Session::put('bill_and_ship_is_same', false);
        }

        if(Session::has('bill_and_ship_is_same') && Session::get('bill_and_ship_is_same')){
            return redirect()->route('front.checkout.payment');
        }else{
            return redirect()->route('front.checkout.shipping');
        }

    }


    public function shipping()
    {

        if(Session::has('bill_and_ship_is_same') && Session::get('bill_and_ship_is_same')){
            return redirect(route('front.checkout.payment'));
        }

        if (!Session::has('cart')) {
            return redirect(route('front.cart'));
        }
        $data['user'] = Auth::user();
        $cart = Session::get('cart');

        $total_tax = 0;
        $cart_total = 0;
        $total = 0;

        foreach($cart as $key => $item){

            $total += ($item['main_price'] + $item['attribute_price']) * $item['qty'];
            $cart_total = $total;
            $item = Item::findOrFail($key);
            if($item->tax){
                $total_tax += $item::taxCalculate($item);
            }
        }
        $shipping = [];
        if(ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->exists()){
            $shipping = ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->first();
            if($cart_total >= $shipping->minimum_price){
                $shipping = $shipping;
            }else{
                $shipping = [];
            }
        }

        if(!$shipping){
            $shipping = ShippingService::whereStatus(1)->where('id','!=',1)->first();
        }
        $discount = [];
        if(Session::has('coupon')){
            $discount = Session::get('coupon');
        }

        //$grand_total = ($cart_total + ($shipping?$shipping->price:0)) + $total_tax;
        // $grand_total = ($cart_total + 0) + $total_tax;
        $grand_total = ($cart_total + 0) + 0;
        $grand_total = $grand_total - ($discount ? $discount['discount'] : 0);
        $state_tax = Auth::check() && Auth::user()->state_id ? Auth::user()->state->price : 0;
        $grand_total = $grand_total + $state_tax;

        $total_amount = $grand_total;
        $data['cart'] = $cart;
        $data['cart_total'] = $cart_total;
        $data['grand_total'] = $total_amount;
        $data['discount'] = $discount;
        $data['shipping'] = 0;
        $data['tax'] = $total_tax;
        $data['payments'] = PaymentSetting::whereStatus(1)->get();

        return view('front.checkout.shipping',$data);
    }

    public function shippingStore(Request $request)
    {
        $request->validate([
            'ship_first_name' => 'required|string|max:50',
            'ship_email' => 'required|email|max:50',
            'ship_phone' => 'required|regex:/[0-9]{9}/|min:8|max:12',
            'ship_address1' => 'required|max:200',
            'ship_zip' => 'required|digits:6',
            'ship_city' => 'required|max:100',
            'ship_state' => 'required|max:50',
            'ship_country' => 'required|max:100',
        ]);

        Session::put('shipping_address',$request->all());
        return redirect(route('front.checkout.payment'));
    }



    public function payment()
    {
        if(!Session::has('billing_address')){
            return redirect(route('front.checkout.billing'));
        }

        if(!Session::has('shipping_address')){
            return redirect(route('front.checkout.shipping'));
        }else{
            $shipping_state = Session::get('shipping_address')['ship_state'];
        }


        if (!Session::has('cart')) {
            return redirect(route('front.cart'));
        }
        $data['user'] = Auth::user();
        $cart = Session::get('cart');

        $total_tax = 0;
        $cart_total = 0;
        $total = 0;

        foreach($cart as $key => $item){

            $total += ($item['main_price'] + $item['attribute_price']) * $item['qty'];
            $cart_total = $total;
            $item = Item::findOrFail($key);
            if($item->tax){
                $total_tax += $item::taxCalculate($item);
            }
        }
        $shipping = [];
        if(ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->exists()){
            $shipping = ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->first();
            if($cart_total >= $shipping->minimum_price){
                $shipping = $shipping;
            }else{
                $shipping = [];
            }
        }

        if(!$shipping){
            if($shipping_state != "Delhi") {$shipping_state = "Outside Delhi";}
            $shipping = ShippingService::whereStatus(1)->where('title','=',$shipping_state)->first();
        }
        $discount = [];
        if(Session::has('coupon')){
            $discount = Session::get('coupon');
        }

        // $grand_total = ($cart_total + ($shipping?$shipping->price:0)) + $total_tax;
        $grand_total = ($cart_total + ($shipping?$shipping->price:0)) + 0;
        $grand_total = $grand_total - ($discount ? $discount['discount'] : 0);
        $state_tax = Auth::check() && Auth::user()->state_id ? Auth::user()->state->price : 0;
        $grand_total = $grand_total + $state_tax;


        $total_amount = $grand_total;

        $data['cart'] = $cart;
        $data['cart_total'] = $cart_total;
        $data['grand_total'] = $total_amount;
        $data['discount'] = $discount;
        $data['shipping'] = $shipping;
        $data['tax'] = $total_tax;
        $data['payments'] = PaymentSetting::whereStatus(1)->get();
        return view('front.checkout.payment',$data);
    }

	public function checkout(PaymentRequest $request)
	{
        $input = $request->all();

        $checkout = false;
        $payment_redirect = false;
        $payment = null;

        if(Session::has('currency')){
            $currency = Currency::findOrFail(Session::get('currency'));
        }else{
            $currency = Currency::where('is_default',1)->first();
        }

        // use currency check
        $usd_supported = ['USD','EUR'];
        $paypal_supported = ['USD','EUR','AUD','BRL','CAD','HKD','JPY','MXN','NZD','PHP','GBP','RUB'];
        $paystack_supported = ['NGN'];
        switch ($input['payment_method']) {

            case 'Stripe':
                if(!in_array($currency->name,$usd_supported)){
                    Session::flash('error',__('Currency Not Supported'));
                    return redirect()->back();
                }
                $checkout = true;
                $payment = $this->stripeSubmit($input);
            break;

            case 'Paypal':
                if(!in_array($currency->name,$paypal_supported)){
                    Session::flash('error',__('Currency Not Supported'));
                    return redirect()->back();
                }
                $checkout = true;
                $payment_redirect = true;
                $payment = $this->paypalSubmit($input);
            break;


            case 'Mollie':
                if(!in_array($currency->name,$usd_supported)){
                    Session::flash('error',__('Currency Not Supported'));
                    return redirect()->back();
                }
                $checkout = true;
                $payment_redirect = true;
                $payment = $this->MollieSubmit($input);
            break;

            case 'Paystack':
                if(!in_array($currency->name,$paystack_supported)){
                    Session::flash('error',__('Currency Not Supported'));
                    return redirect()->back();
                }
                $checkout = true;
                $payment = $this->PaystackSubmit($input);

            break;

            case 'Bank':
                $checkout = true;
                $payment = $this->BankSubmit($input);
            break;

            case 'PayU':
                return redirect()->route('front.checkout.payu');
            break;

            case 'Cash On Delivery':
                $checkout = true;
                $payment = $this->cashOnDeliverySubmit($input);
            break;

        }



        if($checkout){
            if($payment_redirect){

                if($payment['status']){
                    return redirect()->away($payment['link']);
                }else{
                    Session::put('message',$payment['message']);
                    return redirect()->route('front.checkout.cancle');
                }
            }else{
                if($payment['status']){
                    return redirect()->route('front.checkout.success');
                }else{
                    Session::put('message',$payment['message']);
                    return redirect()->route('front.checkout.cancle');
                }
            }
        }else{
            return redirect()->route('front.checkout.cancle');
        }

	}

	public function paymentRedirect(Request $request)
	{
        $responseData = $request->all();
        if(Session::has('order_payment_id')){
            $payment = $this->paypalNotify($responseData);
            if($payment['status']){
                return redirect()->route('front.checkout.success');
            }else{
                Session::put('message',$payment['message']);
                return redirect()->route('front.checkout.cancle');
            }
        }else{
            return redirect()->route('front.checkout.cancle');
        }
    }

	public function mollieRedirect(Request $request)
	{

        $responseData = $request->all();

        $payment = Mollie::api()->payments()->get(Session::get('payment_id'));
        $responseData['payment_id'] = $payment->id;
        if($payment->status == 'paid'){
            $payment = $this->mollieNotify($responseData);
            if($payment['status']){
                return redirect()->route('front.checkout.success');
            }else{
                Session::put('message',$payment['message']);
                return redirect()->route('front.checkout.cancle');
            }
        }else{
            return redirect()->route('front.checkout.cancle');
        }

    }

	public function paymentSuccess()
	{
        if(Session::has('order_id')){
            $order_id = Session::get('order_id');
            $order = Order::find($order_id);
            $cart = json_decode($order->cart, true);

            $this->orderAlert($order);

            return view('front.checkout.success',compact('order','cart'));
        }

        return redirect()->route('front.index');

	}

    public function orderAlert($order) {
        if($order){
            $cart = json_decode($order->cart, true);
            $setting = Setting::first();
            if($setting->is_twilio == 1){
                // message
                $sms = new SmsHelper();
                $user_number = $order->user->phone;
                if($user_number){
                    $sms->SendSms($user_number,"'purchase'");
                }
            }
                
            PriceHelper::Transaction($order->id,$order->transaction_number,EmailHelper::getEmail(),PriceHelper::OrderTotal($order,'trns'));
            PriceHelper::LicenseQtyDecrese($cart);
            PriceHelper::stockDecrese();

            // User Email
            
            $body = view('emails.order-user', compact('order'))->render();
            $emailData = [
                'to' => EmailHelper::getEmail(),
                'subject' => "Your Order has been placed successfully | ".$setting->title,
                'body' => $body,
            ];
    
            $email = new EmailHelper();
            $email->sendCustomMail($emailData);
            
            // End User Email

            // User SMS Start
                try {
                    /*$url = 'https://www.perfectbulksms.co.in/Sendsms.aspx';
                    $params = array(
                        'ApiKey' => 'c2VxZWJ5aGV5bXZqZWRo',
                        'EntityID' => '1201160378903457730',
                        'SenderID' => 'RPLOCK',
                        'TemplateID' => '1107167826775093220',
                        'Mobileno' => EmailHelper::getPhone(),
                        'Message'   =>  $message,
                    );*/
                    
                    $text = "Hello {user_name} we have received your order on {order_date} with order ID {order_number}. We are processing it now and will keep you updated on the status. Thank you! Harrison Locks R P Locks Company";
                    $replacements = array(
                        "/{user_name}/" => EmailHelper::getFirstName(),
                        "/{order_date}/" => $order->created_at->format('d M y'),
                        "/{order_number}/" => $order->transaction_number
                    );
                    
                    $message = preg_replace(array_keys($replacements), array_values($replacements), $text);
                    $url = 'https://japi.instaalerts.zone/httpapi/QueryStringReceiver';
                    $params = array(
                        'ver' => '1.0',
                        'encrpt' => '0',
                        'key' => 'XGbelXVKN3znKAZNkghdmQ==',
                        'dlt_entity_id' => '1201160378903457730',
                        'send' => 'RPLOCK',
                        'dlt_template_id' => '1107167826775093220',
                        'dest' => EmailHelper::getPhone(),
                        'text'   =>  $message
                    );
                    
                    $url .= '?' . http_build_query($params);
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    $response = curl_exec($ch);
                    
                } catch (\Throwable $th) {
                    // throw $th;
                }
            // User SMS END

            // admin Email
            
            $body = view('emails.order-admin', compact('order'))->render();
            $emailData = [
                'to' => $setting->email_from,
                'subject' => "New Order received on ".$setting->title."!",
                'body' => $body,
            ];
    
            $email = new EmailHelper();
            $email->sendCustomMail($emailData);
            // End admin Email

            Session::forget('cart');
            Session::forget('discount');
            Session::forget('coupon');
        }

        return;
    }



	public function paymentCancle()
	{
        $message = '';
        if(Session::has('message')){
            $message = Session::get('message');
            Session::forget('message');
        }else{
            $message = __('Payment Failed!');
        }
        Session::flash('error',$message);
        return redirect()->route('front.checkout.billing');
	}

    public function stateSetUp($state_id)
	{

        if (!Session::has('cart')) {
            return redirect(route('front.cart'));
        }

        $cart = Session::get('cart');
        $total_tax = 0;
        $cart_total = 0;
        $total = 0;
        foreach($cart as $key => $item){

            $total += ($item['main_price'] + $item['attribute_price']) * $item['qty'];
            $cart_total = $total;
            $item = Item::findOrFail($key);
            if($item->tax){
                $total_tax += $item::taxCalculate($item);
            }
        }

        $shipping = [];
        if(ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->exists()){
            $shipping = ShippingService::whereStatus(1)->whereId(1)->whereIsCondition(1)->first();
            if($cart_total >= $shipping->minimum_price){
                $shipping = $shipping;
            }else{
                $shipping = [];
            }
        }

        if(!$shipping){
            $shipping = ShippingService::whereStatus(1)->where('id','!=',1)->first();
        }
        $discount = [];
        if(Session::has('coupon')){
            $discount = Session::get('coupon');
        }

        $grand_total = ($cart_total + ($shipping?$shipping->price:0)) + $total_tax;
        $grand_total = $grand_total - ($discount ? $discount['discount'] : 0);

        $state_price = 0;
        if($state_id){
            $state = State::findOrFail($state_id);
            if($state->type == 'fixed'){
                $state_price = $state->price;
            }else{
                $state_price = ($cart_total * $state->price) / 100;
            }

        }else{
            if(Auth::check() && Auth::user()->state_id){
                $state = Auth::user()->state;
                if($state->type == 'fixed'){
                    $state_price = $state->price;
                }else{
                    $state_price = ($cart_total * $state->price) / 100;
                }
            }else{
                $state_price = 0;
            }
        }

        $total_amount = $grand_total + $state_price;

        $data['state_price'] = PriceHelper::setCurrencyPrice($state_price);
        $data['grand_total'] = PriceHelper::setCurrencyPrice($total_amount);

        return response()->json($data);

    }

    public function PayUSubmit() {
        $data = PaymentSetting::whereUniqueKeyword('payu')->first();
        $paydata = $data->convertJsonData();
        if($paydata['payu_check_sandbox'] == 1) {
            $client = $paydata['test_client_id'];
            $secret = $paydata['test_secret_key'];
            $base_url = 'https://test.payu.in';
        } else {
            $client = $paydata['client_id'];
            $secret = $paydata['secret_key'];
            $base_url = 'https://secure.payu.in';
        }
        Config::set('services.payu.key', $client);
        Config::set('services.payu.secret', $secret);

        
        $txn_id = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
        
        $data['payment_method'] = 'PayU';
        $data['payment_status'] = 'Processing';
        $data['order_status'] = 'Pending';
        $data['charge_id'] = $txn_id;

        $order = OrderHelper::place($data);
        Session::put('order_id',$order->id);

        $info = [
            'client' => $client,
            'secret' => $secret,
            'base_url' => $base_url,
            'txnid' => $txn_id,
            'amount' => PriceHelper::OrderTotal($order,'trns'),
            'firstname' => EmailHelper::getFirstName(),
            'email' => EmailHelper::getEmail(),
            'productinfo' => 'Payment via PayU from Harrison',
            'surl' => route('front.checkout.payu.success'),
            'furl' => route('front.checkout.payu.cancel'),
            'service_provider' => 'payu_paisa',
        ];

        return view('front.checkout.payu', compact('info'));
    }

    public function payUSuccess(Request $request)
    {
        $response = $request->all();

        if(!empty($response) && $response['status'] == 'success') {
            $order = Order::where('charge_id', $response['txnid'])->first();

            if($order) {
                $order->payment_status = "Paid";
                $order->txnid = $response['txnid'];
                $order->save();

                $this->orderAlert($order);
                $cart = json_decode($order->cart, true);

                return view('front.checkout.success',compact('order','cart'));
            }
        }

        return redirect()->route('front.index');
    }

    public function payUCancel(Request $request)
    {
        $response = $request->all();
        
        if(!empty($response) && $response['status']) {
            $order = Order::where('charge_id', $response['txnid'])->first();

            if($order) {
                $order->payment_status = "Failed";
                $order->save();

                $cart = json_decode($order->cart, true);

                return redirect()->route('front.checkout.cancle');
            }
        }

        return redirect()->route('front.index');
    }

}
