
<a href="javascript:;" data-target="{{route('fornt.compare.product',$item->id)}}" class="product-link-icon move-top-bottom product_compare" data-toggle="tooltip"
    data-placement="top" title="" data-original-title="Compare">
    <i class="feather icon-feather-repeat"></i>
</a>
<a href="{{route('user.wishlist.store',$item->id)}}" class="product-link-icon move-top-bottom wishlist_store" data-toggle="tooltip"
    data-placement="top" title="" data-original-title="{{__('Add to Wishlist')}}">
    <i class="feather icon-feather-heart"></i>
</a>

@if ($sitem->item_type != 'affiliate')
    @if ($sitem->is_stock() && $sitem->disallow_add_to_cart == 0)
    <a class="product-link-icon move-top-bottom add_to_single_cart"  data-target="{{ $sitem->id }}" href="javascript:;"  data-toggle="tooltip"
                                        data-placement="top" title="" data-original-title="Add to cart"><i class="eather icon-feather-shopping-cart"></i>
    </a>
    @else
    <a class="product-link-icon move-top-bottom" href="{{route('front.product',$sitem->slug)}}" title="{{__('Details')}}" data-toggle="tooltip"
                                        data-placement="top" data-original-title="Details"><i class="fa fa-arrow-right"></i></a>
    @endif
@else
<a class="product-link-icon move-top-bottom" href="{{$sitem->affiliate_link}}" target="_blank" title="{{__('Buy Now')}}"><i class="fa fa-arrow-right"></i></a>
@endif