<?php

namespace App\Repositories\Front;

use App\{
    Models\Cart,
    Models\Item,
    Models\PromoCode,
    Helpers\PriceHelper
};
use App\Models\AttributeOption;
use App\Models\Attribute;
use Illuminate\Support\Facades\Session;

class CartRepository
{
    /**
     * Store cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store($request)
    {
        
        $msg = '';
        $qty_check  = 0;
        $input = $request->all();
        $input['option_name']=[];
        $input['option_price']=[];
        $input['attr_name'] =[];
        $cart = Session::get('cart');
        $item = Item::where('id',$input['item_id'])->first();
        $single = isset($request->type) ? ($request->type == '1' ? 1 : 0 ) : 0;
        $qty = $input['quantity']??1;
        $qty = is_numeric($qty) ? $qty : 1;
        $qty = ($qty > $item->stock)?$item->stock:$qty;
        
        if(Session::has('cart')){
            if($item->item_type == 'digital' || $item->item_type == 'license'){
                $check = array_key_exists($input['item_id'],Session::get('cart'));

                if($check){
                    return __('Product all-ready added');
                }else{
                    if(array_key_exists($input['item_id'].'-',Session::get('cart'))){
                        return __('Product all-ready added');
                    }
                }
            }

        }

        $option_id = [];
        if($single == 1){
            $attr_name = [];
            $option_name = [];
            $option_price = [];

            if(count($item->attributes) > 0){
                foreach($item->attributes as $attr){
                    if(isset($attr->options[0]->name)){
                        $attr_name[] = $attr->name;
                        $option_name[] = $attr->options[0]->name;
                        $option_price[] = $attr->options[0]->price;
                        $option_id[] = $attr->options[0]->id;
                    }
                }
            }

            $input['attr_name'] = $attr_name;
            $input['option_price'] = $option_price;
            $input['option_name'] = $option_name;
            $input['option_id'] = $option_id;

            if($request->quantity != 'NaN'){
                $qty = $request->quantity;
                $qty = ($qty > $item->stock)?$item->stock:$qty;
                $qty_check = 1;
            }else{
                $qty = 1;
            }

        }else{

            if($input['attribute_ids']){
                foreach(explode(',',$input['attribute_ids']) as $attrId){
                    $attr = Attribute::findOrFail($attrId);
                    $attr_name[] = $attr->name;
                }
                $input['attr_name'] = $attr_name;
            }

            if($input['options_ids']){
                foreach(explode(',',$input['options_ids']) as $optionId){
                    $option = AttributeOption::findOrFail($optionId);
                    $option_name[] = $option->name;
                    $option_price[] = $option->price;
                    $option_id[] = $option->id;
                }
                $input['option_name'] = $option_name;
                $input['option_price'] = $option_price;
            }
        }


        if (!$item) {
            abort(404);
        }


        $option_price = array_sum($input['option_price']);
        $attribute['names'] = $input['attr_name'];
        $attribute['option_name'] = $input['option_name'];

        if(isset($request->item_key) && $request->item_key !=(int) 0){
            $cart_item_key = explode('-',$request->item_key)[1];

        }else{
            $cart_item_key = str_replace(' ','',implode(',',$attribute['option_name']));
        }

        $attribute['option_price'] = $input['option_price'];
        $cart = Session::get('cart');
        
        // if cart is empty then this the first product
        if (!$cart || !isset($cart[$item->id.'-'.$cart_item_key])) {
            $license_name = json_decode($item->license_name,true);
            $license_key = json_decode($item->license_name,true);
            $cart [$item->id.'-'.$cart_item_key] = [
                    'item_id' => $item->id,
                    'sku' => $item->sku,
                    'product_code' => $item->product_code??null,
                    'options_id' => $option_id,
                    'attribute' => $attribute,
                    'attribute_price' => $option_price,
                    "name" => $item->name,
                    "slug" => $item->slug,
                    "qty" => $qty,
                    "price" => PriceHelper::grandPrice($item),
                    "main_price" => $item->discount_price,
                    "photo" => $item->photo,
                    "item_type" => $item->item_type,
                    'item_l_n' => $item->item_type == 'license' ? end($license_name) : null,
                    'item_l_k' => $item->item_type == 'license' ? end($license_key) : null,
                    'tax'   =>  ($item->tax)? $item->tax()->select('name', 'value')->first()->toArray() :null,
            ];

            Session::put('cart', $cart);
            return __('Product added successfully! <br><a class="btn btn-link" href="'.route("front.cart").'">Go to Shopping Cart</a>');
        }


        // if cart not empty then check if this product exist then increment quantity
        if (isset($cart[$item->id.'-'.$cart_item_key])) {

            $cart = Session::get('cart');
            // $cart[$item->id.'-'.$cart_item_key]['attribute'] = $attribute;
            // $cart[$item->id.'-'.$cart_item_key]['attribute_price'] = $option_price;
            if($qty_check == 1){
                $OLDqTY = $cart[$item->id.'-'.$cart_item_key]['qty'];
                if($OLDqTY > $qty){
                    $qtyMsg = "Product removed successfully!";
                }else{
                    $qtyMsg = "Product added successfully!";
                }
                $cart[$item->id.'-'.$cart_item_key]['qty'] =  $qty;
            } else {
                $updtd_qty = $cart[$item->id.'-'.$cart_item_key]['qty'] + $qty;
                $cart[$item->id.'-'.$cart_item_key]['qty'] = ($updtd_qty > $item->stock)?$item->stock:$updtd_qty;
            }

            Session::put('cart', $cart);
            
            if($qty_check == 1){
                $mgs = __($qtyMsg.' <br><a class="btn btn-link" href="'.route("front.cart").'">Go to Shopping Cart</a>');
            }else{
                $mgs = __('Product added successfully! <br><a class="btn btn-link" href="'.route("front.cart").'">Go to Shopping Cart</a>');
            }

            $qty_check = 0;
            return $mgs;
        }
            return __('Product added successfully! <br><a class="btn btn-link" href="'.route("front.cart").'">Go to Shopping Cart</a>');

    }

	public function promoStore($request)
	{

        $input = $request->all();
        // $promo_code = PromoCode::where('status', 1)->whereCodeName($input['code'])->where('no_of_times', '>', 0)->first();
        $promo_code = PromoCode::where('status', 1)->whereCodeName($input['code'])->where('start_at', '<=', now())->first();

        if($promo_code) {

            if(!is_null($promo_code->coupon_limit) && $promo_code->coupon_limit <= 0 ) {
                return [
                    'status'  => false,
                    'message' => __('Sorry! Coupon usage limit has been reached.')
                ];
            }

            if(!is_null($promo_code->expired_at) && $promo_code->expired_at <= now() ) {
                return [
                    'status'  => false,
                    'message' => __('Sorry! Coupon expired!')
                ];
            }

            $cart = Session::get('cart');
            $cartTotal = PriceHelper::cartTotal($cart, 2);
            $cart_data = collect($cart);
            $cart_item_ids = $cart_data->pluck('item_id')->toArray();


            if($promo_code->no_of_times_per_user > 0) {
                if(!Auth::check()) {
                    return [
                        'status'  => false,
                        'message' => __('Please Login/Register to apply this coupon code!')
                    ];
                }
                // $coupon_status = Order::where('user_id', Auth::user()->id)->where('discount', 'like', '%"code_name":"TST20OFF"%')->count();
                $coupon_status = Order::where('user_id', Auth::user()->id)->where('discount', 'like', '%"code_name":"'.$input['code'].'"%')->count();
                
                if($coupon_status >= $promo_code->no_of_times_per_user) {
                    return [
                        'status'  => false,
                        'message' => __('Sorry you have already used this Coupon!')
                    ];
                }
            }

            if($promo_code->min_cart_amt > 0 &&  $cartTotal < $promo_code->min_cart_amt) {
                return [
                    'status'  => false,
                    'message' => __('Minimum cart amount should be '.$promo_code->min_cart_amt.'!')
                ];
            }

            if(!empty($cart_item_ids) && $promo_code->items()->count()) {
                $discountable_item_ids = $promo_code->items()->whereIn('item_id', $cart_item_ids)->pluck('item_id');
                
                if($discountable_item_ids->count()) {

                    $discount = $this->getItemsDiscount($cart_data, $discountable_item_ids, $promo_code->discount,$promo_code->type,$promo_code->up_to,$cartTotal);
                } else {
                    return [
                        'status'  => false,
                        'message' => __('Promo code related items not found!')
                    ];
                }

            } else {

                $discount = $this->getDiscount($promo_code->discount,$promo_code->type,$promo_code->up_to,$cartTotal);
            }

            $coupon= [
                'discount' => $discount['sub'],
                'code'  => $promo_code,
                'discounted_items'  => $discount['discounted_items'],
            ];
            Session::put('coupon', $coupon);

            return [
                'status'  => true,
                'message' => __('Promo code applied successfully!')
            ];
        }else{
            return [
                'status'  => false,
                'message' => __('No coupon code found')
            ];
        }
    }

    public function promoRemove($request)
	{

        $input = $request->all();
        
        $promo_code = Session::get('coupon');
        if($promo_code) {
            Session::forget('coupon');
            return [
                'status'  => true,
                'message' => __('Promo code removed successfully!')
            ];
        }else{
            return [
                'status'  => false,
                'message' => __('No coupon code found')
            ];
        }
    }



	public function getCart()
	{
        $cart = Session::has('cart') ? Session::get('cart') : null;
        return $cart;

    }

    public function getDiscount($discount,$type,$up_to = 0,$price){
        if($type == 'amount'){
            $sub = $discount;
        }else{
            $val = $price / 100;
            $sub = $val * $discount;
        }

        if($up_to > 0) {
            ($sub > $up_to)?$sub = $up_to:'';
        }

        $total = $price - $sub;

        return [
            'sub' => $sub,
            'total' => $total,
            'discounted_items' => [],
        ];
    }

    public function getItemsDiscount($cart_data, $discountable_item_ids, $discount, $type, $up_to = 0, $total){
        
        $items = $cart_data->whereIn('item_id', $discountable_item_ids);
        $price = 0;

        foreach($items as $item) {
            $price +=($item['main_price'] + $item['attribute_price']) * $item['qty'];
        }

        
        if($type == 'amount'){
            $sub = $discount;

        }else{
            $val = $price / 100;
            $sub = $val * $discount;
        }

        if($up_to > 0) {
            ($sub > $up_to)?$sub = $up_to:'';
        }

        $total = $total - $sub;

        return [
            'sub' => $sub,
            'total' => $total,
            'discounted_items' => $discountable_item_ids->toArray()??[],
        ];
    }

    public function updateCartDiscount() {
        if(Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $cart = Session::get('cart');
            $cartTotal = PriceHelper::cartTotal($cart, 2);
            $cart_data = collect($cart);
            $cart_item_ids = $cart_data->pluck('item_id')->toArray();

            $promo_code = PromoCode::where('status', 1)->whereCodeName($coupon['code']->code_name)->first();
            if(!empty($cart_item_ids) && $promo_code->items()->count()) {
                $discountable_item_ids = $promo_code->items()->whereIn('item_id', $cart_item_ids)->pluck('item_id');

                $discount = $this->getItemsDiscount($cart_data, $discountable_item_ids, $promo_code->discount,$promo_code->type,$promo_code->up_to,$cartTotal);

            } else {
                $discount = $this->getDiscount($coupon['code']->discount,$coupon['code']->type,$coupon['code']->up_to,$cartTotal);
            }

            $coupon= [
                'discount' => $discount['sub'],
                'code'  => $coupon['code'],
                'discounted_items' => $discount['discounted_items'],
            ];
            Session::put('coupon',$coupon);
        }
        return;
    } 

}
