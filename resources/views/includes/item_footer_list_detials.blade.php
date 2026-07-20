<div class="product-category">
    <a href="{{route('front.catalog').'?category='.$sitem->category->slug}}">{{$sitem->category->name}}</a>
</div>
<h3 class="product-title">
    <a href="{{route('front.product',$sitem->slug)}}">
        {{ strlen(strip_tags($sitem->name)) > $name_string_count ? substr(strip_tags($sitem->name), 0, 150): strip_tags($sitem->name) }}
    </a>
</h3>
<div class="rating-stars">
    {!! renderStarRating($sitem->reviews->avg('rating')) !!}
</div>
<h4 class="product-price">
    @if ($sitem->previous_price !=0)
    <del>{{PriceHelper::setPreviousPrice($sitem->previous_price)}}</del>
    @endif
    {{PriceHelper::grandCurrencyPrice($sitem)}}  
</h4>

<p class="text-sm sort_details_show  text-muted hidden-xs-down my-1">
{{ strlen(strip_tags($sitem->sort_details)) > 100 ? substr(strip_tags($sitem->sort_details), 0, 100) : strip_tags($sitem->sort_details) }}
</p>

<div>
@if($sitem->product_inquiry)
    <button class="btn btn-primary m-0 a-t-c-mr product_inquiry_btn mb-0" type="button">
        <span>Inquiry Now</span>
    </button>
@endif
</div>