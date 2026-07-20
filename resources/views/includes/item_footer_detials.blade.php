{{--
<div class="product-category">
    <a href="{{route('front.catalog').'?category='.$sitem->category->slug}}">{{$sitem->category->name}}</a>
</div>
--}}
<div class="product-footer text-center padding-10px-bottom">
    <a href="{{route('front.product',$sitem->slug)}}"
        class="text-extra-dark-gray font-weight-500 d-inline-block">
        {{ strlen(strip_tags($sitem->name)) > 150 ? substr(strip_tags($sitem->name), 0, 150) : strip_tags($sitem->name) }}
    </a>
    <div class="product-price text-medium">
        @if ($sitem->previous_price !=0)
        <del>{{PriceHelper::setPreviousPrice($sitem->previous_price)}}</del>
        @endif
        {{PriceHelper::grandCurrencyPrice($sitem)}}

        @if($sitem->product_inquiry)
        <button class="btn btn-primary btn-sm ml-2 a-t-c-mr product_inquiry_btn" type="button" title="{{__('Inquiry Now')}}" pid="{{ $sitem->id }}" ptitle="{{ $sitem->name }}" action="{{ route('product.inquiry', $sitem->id) }}">
            <span>Inquiry Now</span>
        </button>
        @endif
    </div>
</div>