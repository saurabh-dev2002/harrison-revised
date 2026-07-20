
@php
    $cart = Session::has('cart') ? Session::get('cart') : [];
    $total =0;
    $option_price = 0;
    $cartTotal = 0;
@endphp

<div class="cart_tbl">    
    <div class="table-responsive shopping-cart">
            <div class="text-end">
              <a class="btn btn-dark-gray btn-sm btn-fancy d-lg-none" href="{{route('front.cart.clear')}}">
                <span>{{__('Clear Cart')}}</span>
              </a>
            </div>
            <br>
            <table class="table table-bordered">

              <thead>
                <tr>
                  <th>{{__('Product Name')}}</th>
                  <th>{{__('Product Price')}}</th>
                  <th class="text-center">{{__('Quantity')}}</th>
                  <th class="text-center">{{__('Subtotal')}}</th>
                  <th class="text-center"><a class="btn btn-dark-gray btn-sm btn-fancy" href="{{route('front.cart.clear')}}"><span>{{__('Clear Cart')}}</span></a></th>
                </tr>
              </thead>

              <tbody id="cart_view_load" data-target="{{route('cart.get.load')}}">

                @foreach ($cart as $key => $item)
                @php

                    $cartTotal +=  ($item['main_price'] + $total + $item['attribute_price']) * $item['qty'];
                @endphp
                <tr>
                    <td>
                      <div class="product-item"><a class="product-thumb" href="{{route('front.product',$item['slug'])}}"><img src="{{asset('assets/images/'.$item['photo'])}}" alt="Product"></a>
                        <div class="product-info">
                          <h4 class="product-title"><a href="{{route('front.product',$item['slug'])}}">
                            {{ strlen(strip_tags($item['name'])) > 45 ? substr(strip_tags($item['name']), 0, 45) . '...' : strip_tags($item['name']) }}

                        </a></h4>

                          @foreach ($item['attribute']['option_name'] as $optionkey => $option_name)
                          <span><em>{{$item['attribute']['names'][$optionkey]}}:</em> {{$option_name}} ({{PriceHelper::setCurrencyPrice($item['attribute']['option_price'][$optionkey])}})</span>
                          @endforeach
                        </div>
                      </div>
                    </td>
                    <td class="text-center text-lg" data-label="Product Price">{{PriceHelper::setCurrencyPrice($item['main_price'])}}</td>

                    <td class="text-center" data-label="Quantity">
                     @if ($item['item_type'] != 'digital')
                        <div class="qtySelector product-quantity">
                        <span class="decreaseQtycart cartsubclick" data-id="{{$key}}" data-target="{{PriceHelper::GetItemId($key)}}"><i class="fas fa-minus"></i></span>
                        <input type="text" disabled class="qtyValue cartcart-amount" value="{{$item['qty']}}">
                        <span class="increaseQtycart cartaddclick" data-id="{{$key}}" data-target="{{PriceHelper::GetItemId($key)}}"><i class="fas fa-plus"></i></span>
                          <input type="hidden" value="3333" id="current_stock">
                      </div>
                     @endif

                    </td>
                    <td class="text-center text-lg" data-label="Subtotal">{{PriceHelper::setCurrencyPrice($item['main_price'] * $item['qty'])}}</td>

                    <td class="text-center" data-label="Action"><a class="remove-from-cart" href="{{route('front.cart.destroy',$key)}}" data-toggle="tooltip" title="Remove item"><i class="icon-x"></i></a></td>
                  </tr>
                @endforeach

              </tbody>
            </table>
          </div>
    
</div>


  <div class="card mt-4 coupon_code">
      <div class="card-body">
        <div class="shopping-cart-footer">
            <div class="column col-md-3">
                @if(Session::has('coupon'))
                      <form class="coupon-form" method="post" id="coupon_form" action="{{route('front.promo.remove')}}">
                        @csrf
                        <div class="coupon-code-panel">
                        <input class="form-control form-control-sm" name="code" type="text" value="{{ Session::get('coupon')['code']['code_name'] }}" readonly>
                              <button class="btn apply-coupon-btn text-uppercase" type="submit">{{__('Remove')}}</button>
                          </div>
                      </form>
                  @else
                      <form class="coupon-form" method="post" id="coupon_form" action="{{route('front.promo.submit')}}">
                        @csrf
                          <div class="coupon-code-panel">
                              <input class="form-control form-control-sm" type="text" name="code" placeholder="Coupon code" required>
                              <button class="btn apply-coupon-btn text-uppercase" type="submit">Apply</button>
                          </div>
                      </form>
                  @endif
            </div>

            <div class="text-right text-lg column {{Session::has('coupon') ? '' : 'd-none'}}"><span class="text-muted">{{__('Discount')}} ({{Session::has('coupon') ? Session::get('coupon')['code']['title'] : ''}}) : </span><span class="text-gray-dark">{{PriceHelper::setCurrencyPrice(Session::has('coupon') ? Session::get('coupon')['discount'] : 0)}}</span></div>
            

            <div class="text-right column text-lg"><span class="text-muted">{{__('Subtotal')}}: </span><span class="text-gray-dark">{{PriceHelper::setCurrencyPrice($cartTotal - (Session::has('coupon') ? Session::get('coupon')['discount'] : 0))}}</span></div>


        </div>
        <div class="shopping-cart-footer">
            <div class="column"><a class="btn btn-dark-gray btn-large btn-fancy margin-15px-top" href="{{route('front.catalog')}}"><span><i class="fa fa-arrow-left"></i> {{__('Back to Shopping')}}</span></a></div>
            <div class="column"><a class="btn btn-dark-gray btn-large btn-fancy margin-15px-top" href="{{route('front.checkout.billing')}}"><span>{{__('Proceed to checkout')}} <i class="fa fa-arrow-right"></i></span></a></div>
        </div>
      </div>
  </div>
</div>
{{--
<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="row align-items-center">
                <div class="col-12">
                    <table class="table cart-products margin-60px-bottom md-margin-40px-bottom sm-no-margin-bottom">
                        <thead>
                            <tr>
                                <th scope="col" class="alt-font"></th>
                                <th scope="col" class="alt-font"></th>
                                <th scope="col" class="alt-font">Product</th>
                                <th scope="col" class="alt-font">Price</th>
                                <th scope="col" class="alt-font">Quantity</th>
                                <th scope="col" class="alt-font">Total</th>
                            </tr>
                        </thead>
                        <tbody id="cart_view_load" data-target="{{route('cart.get.load')}}">
                        @foreach ($cart as $key => $item)
                          @php
                              $cartTotal +=  ($item['main_price'] + $total + $item['attribute_price']) * $item['qty'];
                          @endphp
                            <tr> 
                                <td class="product-remove">
                                    <a href="{{route('front.cart.destroy',$key)}}" class="btn-default text-large">&times;</a>
                                </td>
                                <td class="product-thumbnail"><a href="{{route('front.product',$item['slug'])}}">
                                  <img class="cart-product-image" src="{{asset('assets/images/'.$item['photo'])}}" alt=""></a>
                                </td>
                                <td class="product-name">
                                    <a href="{{route('front.product',$item['slug'])}}">{{ strlen(strip_tags($item['name'])) > 45 ? substr(strip_tags($item['name']), 0, 45) . '...' : strip_tags($item['name']) }}</a>
                                    <span class="variation"> Size: L</span>
                                    @foreach ($item['attribute']['option_name'] as $optionkey => $option_name)
                                      <span class="variation">{{$item['attribute']['names'][$optionkey]}}: {{$option_name}} ({{PriceHelper::setCurrencyPrice($item['attribute']['option_price'][$optionkey])}})</span>
                                    @endforeach
                                </td>
                                <td class="product-price" data-title="Price">{{PriceHelper::setCurrencyPrice($item['main_price'])}}</td>
                                <td class="product-quantity" data-title="Quantity">
                                    <div class="quantity">
                                        <label class="screen-reader-text">Quantity</label>
                                        <input type="button" value="-" class="qty-minus qty-btn decreaseQtycart cartsubclick" data-quantity="minus" data-field="quantity" data-id="{{$key}}" data-target="{{PriceHelper::GetItemId($key)}}">
                                        <input class="input-text qty-text" type="number" name="quantity" value="{{$item['qty']}}">
                                        <input type="button" value="+" class="qty-plus qty-btn increaseQtycart cartaddclick" data-quantity="plus" data-field="quantity" data-id="{{$key}}" data-target="{{PriceHelper::GetItemId($key)}}">
                                    </div>
                                </td> 
                                <td class="product-subtotal" data-title="Total">{{PriceHelper::setCurrencyPrice($item['main_price'] * $item['qty'])}}</td> 
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6 md-margin-50px-bottom sm-margin-20px-bottom"> 
                    <div class="coupon-code-panel">
                      <form class="coupon-form" method="post" id="coupon_form" action="{{route('front.promo.submit')}}">
                        @csrf
                        <input class="form-control form-control-sm" name="code" type="text" placeholder="{{__('Coupon code')}}" required>
                        <button class="btn apply-coupon-btn text-uppercase" type="submit"><span>{{__('Apply Coupon')}}</span></button>
                      </form>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-right md-margin-50px-bottom btn-dual">
                    <a href="{{route('front.cart.clear')}}" class="btn btn-fancy btn-small btn-transparent-light-gray">Empty cart</a>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bg-light-gray padding-50px-all lg-padding-30px-tb lg-padding-20px-lr md-padding-20px-tb">
                <span class="alt-font text-large text-extra-dark-gray margin-15px-bottom d-inline-block font-weight-500">Cart totals</span>

                <div class="text-right text-lg column {{Session::has('coupon') ? '' : 'd-none'}}">
                  <span class="text-muted">{{__('Discount')}} <span class="text-small text-extra-medium-gray">{{Session::has('coupon') ? '('.Session::get('coupon')['code']['title'].')' : ''}}</span> : </span>
                  <span class="text-success">{{PriceHelper::setCurrencyPrice(Session::has('coupon') ? Session::get('coupon')['discount'] : 0)}}</span>
                </div>

                <div class="text-right column">
                  <h6 class="d-block font-weight-500 mb-0 text-extra-dark-gray"><span class="text-muted">{{__('Subtotal')}}: </span> {{PriceHelper::setCurrencyPrice($cartTotal - (Session::has('coupon') ? Session::get('coupon')['discount'] : 0))}}</h6>
                </div>
                <div>
                  <a href="{{route('front.checkout.billing')}}" class="btn btn-dark-gray btn-large d-block btn-fancy margin-15px-top">Proceed to checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>
--}}

