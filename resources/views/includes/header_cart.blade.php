@php
    $grandSubtotal = 0;
    $qty = 0;
    $option_price = 0;
@endphp

{{--
@if (Session::has('cart'))
@foreach (Session::get('cart') as $key => $cart)
@php
    $grandSubtotal = ($cart['main_price'] + $grandSubtotal + $cart['attribute_price']) * $cart['qty'];
@endphp
<div class="entry">
  <div class="entry-thumb">
    <a href="{{route('front.product',$cart['slug'])}}">
      <img src="{{asset('assets/images/'.$cart['photo'])}}" alt="Product">
    </a>
  </div>
  <div class="entry-content">
    <h4 class="entry-title"><a href="{{route('front.product',$cart['slug'])}}">
        {{ strlen(strip_tags($cart['name'])) > 15 ? substr(strip_tags($cart['name']), 0, 15) . '...' : strip_tags($cart['name']) }}
    </a></h4>
    <span class="entry-meta">{{$cart['qty']}} x {{PriceHelper::setCurrencyPrice($cart['main_price'])}}</span>
    @foreach ($cart['attribute']['option_name'] as $optionkey => $option_name)
    <span class="att"><em>{{$cart['attribute']['names'][$optionkey]}}:</em> {{$option_name}} ({{PriceHelper::setCurrencyPrice($cart['attribute']['option_price'][$optionkey])}})</span>
    @endforeach

 </div>
  <div class="entry-delete"><a href="{{route('front.cart.destroy',$key)}}"><i class="icon-x"></i></a></div>
</div>
@endforeach
<div class="text-right">
<p class="text-gray-dark py-2 mb-0"><span class="text-muted">{{__('Subtotal')}}:</span> {{PriceHelper::setCurrencyPrice($grandSubtotal)}}</p>
</div>
<div class="d-flex justify-content-between">
<div class="w-50 d-block"><a class="btn btn-primary btn-sm  mb-0" href="{{route('front.cart')}}"><span>{{__('Cart')}}</span></a></div>
<div class="w-50 d-block text-end"><a class="btn btn-primary btn-sm  mb-0" href="{{route('front.checkout.billing')}}"><span>{{__('Checkout')}}</span></a></div>
@else
{{__('Cart empty')}}
  @endif
</div>
--}}

@if (Session::has('cart'))
  @foreach (Session::get('cart') as $key => $cart)
    @php
        $grandSubtotal = ($cart['main_price'] + $grandSubtotal + $cart['attribute_price']) * $cart['qty'];
    @endphp
    <li class="cart-item align-items-center">
        <a href="{{route('front.cart.destroy',$key)}}" class="alt-font close">×</a>
        <div class="product-image">
            <a href="{{route('front.product',$cart['slug'])}}">
              <img src="{{asset('assets/images/'.$cart['photo'])}}" class="cart-thumb" alt="" data-no-retina="">
            </a>
        </div>
        <div class="product-detail alt-font">
            <a href="{{route('front.product',$cart['slug'])}}">
              {{ strlen(strip_tags($cart['name'])) > 45 ? substr(strip_tags($cart['name']), 0, 45) . '...' : strip_tags($cart['name']) }}
            </a>
            <span class="item-ammount">
              {{$cart['qty']}} x {{PriceHelper::setCurrencyPrice($cart['main_price'])}}
            </span>
            @foreach ($cart['attribute']['option_name'] as $optionkey => $option_name)
              <span class="att"><em>{{$cart['attribute']['names'][$optionkey]}}:</em> {{$option_name}} ({{PriceHelper::setCurrencyPrice($cart['attribute']['option_price'][$optionkey])}})</span>
            @endforeach
        </div>
    </li>
  @endforeach
  <li class="cart-item cart-total">
      <div class="alt-font margin-15px-bottom"><span class="w-50 d-inline-block text-medium text-uppercase">Subtotal:</span><span class="w-50 d-inline-block text-right text-medium font-weight-500">{{PriceHelper::setCurrencyPrice($grandSubtotal)}}</span></div>
      <a href="{{route('front.cart')}}" class="btn btn-small btn-dark-gray">view cart</a>
      <a href="{{route('front.checkout.billing')}}" class="btn btn-small btn-fast-blue">checkout</a>
  </li>
@else
<li class="cart-item align-items-center">
  <div class="product-detail alt-font">
    {{__('Cart is empty!')}}
  </div>
</li>
@endif
