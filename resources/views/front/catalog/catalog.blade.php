@push('styles')
<link rel="stylesheet" href="{{asset('assets/front/css')}}/bootstrap.min.css">
<style>

.item_list_carousel {
    width: 300px;
}
.carousel-inner img {
      width: 100%;
      height: 100%;
}
.item_list_carousel .carousel-indicators {
    /* position: static;
    margin-top:20px; */
    top: 80%;
}

.item_list_carousel .carousel-indicators li {
    width: 40px;
    height: unset;
    opacity: 0.75;
    background-color: unset;
    margin: unset;
    padding: 5px;
}

.item_list_carousel .carousel-indicators li img {
    display: block;
    border: solid 1px #fff;
}


.item_list_carousel .carousel-indicators li:hover {
    opacity: 1;
}
.item_list_carousel .carousel-indicators li.active {
    opacity: 1;
}
.item_list_carousel .carousel-inner>.item {
    -webkit-transition: 0s !important;
    -o-transition: 0s !important;
    transition: 0s !important;
}
</style>
@endpush
    
    <!-- Shop Toolbar-->
        @php
        function renderStarRating($rating,$maxRating=5) {
            $fullStar = "<i class = 'far fa-star filled'></i>";
            $halfStar = "<i class = 'far fa-star-half filled'></i>";
            $emptyStar = "<i class = 'far fa-star'></i>";
            $rating = $rating <= $maxRating?$rating:$maxRating;

            $fullStarCount = (int)$rating;
            $halfStarCount = ceil($rating)-$fullStarCount;
            $emptyStarCount = $maxRating -$fullStarCount-$halfStarCount;

            $html = str_repeat($fullStar,$fullStarCount);
            $html .= str_repeat($halfStar,$halfStarCount);
            $html .= str_repeat($emptyStar,$emptyStarCount);
            $html = $html;
            return $html;
        }
        @endphp

<!-- strat default theme -->
        


        <div class="row g-3" id="main_div">
            @if($items->count() > 0)
                @if ($checkType != 'list')
                    @foreach ($items as $item)
                    <div class="col-xl-4 col-md-4 col-6">
                        
                       <div class="product-box">
                            <!-- start product image -->
                            <a href="{{route('front.product',$item->slug)}}">
                                <div class="product-image border-radius-6px">
                                    @if ($item->is_stock())
                                        <div class="product-badge
                                            @if($item->is_type == 'feature')
                                            bg-warning
                                            @elseif($item->is_type == 'new')
                                            bg-danger
                                            @elseif($item->is_type == 'top')
                                            bg-info
                                            @elseif($item->is_type == 'best')
                                            bg-dark
                                            @elseif($item->is_type == 'flash_deal')
                                            bg-success
                                            @endif
                                            "> {{  $item->is_type != 'undefine' ?  ucfirst(str_replace('_',' ',$item->is_type)) : ''   }}
                                        </div>
                                    @else
                                    <div class="product-badge bg-secondary border-default text-body
                                    ">{{__('out of stock')}}</div>
                                    @endif

                                    @if($item->previous_price && $item->previous_price !=0)
                                        <div class="product-badge product-badge2 bg-success"> -{{PriceHelper::DiscountPercentage($item)}}</div>
                                    @endif

                                    {{--
                                    <a href="{{route('front.product',$item->slug)}}">
                                        <img class="default-image" src="{{asset('assets/images/'.$item->thumbnail)}}" alt=""/>
                                        @if($hover_img = $item->galleries->first())
                                        <img class="hover-image" src="{{asset('assets/images/'.$hover_img->photo)}}" alt=""/>
                                        @else
                                        <img class="hover-image" src="{{asset('assets/images/'.$item->thumbnail)}}" alt=""/>
                                        @endif
                                    </a>
                                    --}}

                                    <div class="productlist listCatalog">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <img src="{{asset('assets/images/'.$item->thumbnail)}}">
                                            </div>
                                            @if($item->galleries)
                                                @foreach($item->galleries as $gallery)
                                                <div class="swiper-slide">
                                                    <img src="{{asset('assets/images/'.$gallery->photo)}}">
                                                </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-pagination"></div>
                                    </div>
                                    
                                    {{--
                                    <div id="item_list_carousel_{{$item->id}}" class="item_list_carousel carousel slide" data-ride="carousel" align="center">
                                        <!-- slides -->
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <img src="{{asset('assets/images/'.$item->thumbnail)}}">
                                            </div>
                                            @if($item->galleries)
                                                @foreach($item->galleries as $gallery)
                                                    <div class="carousel-item">
                                                        <img src="{{asset('assets/images/'.$gallery->photo)}}">
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
        
                                        <!-- Left right -->
                                        <a class="carousel-control-prev" href="#item_list_carousel_{{$item->id}}" data-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </a>
                                        <a class="carousel-control-next" href="#item_list_carousel_{{$item->id}}" data-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </a>
                                
                                        <!-- Thumbnails -->
                                        <ol class="carousel-indicators list-inline">
                                            <li class="list-inline-item active">
                                                <a id="carousel-selector-0" class="selected" data-slide-to="0" data-target="#item_list_carousel">
                                                    <img src="{{asset('assets/images/'.$item->thumbnail)}}" class="img-fluid">
                                                </a>
                                            </li>
                                            @if($item->galleries)
                                            @php $c = 1; @endphp
                                                @foreach($item->galleries as $gallery)
                                                <li class="list-inline-item">
                                                    <a id="carousel-selector-{{ $gallery->id }}" data-slide-to="{{ $gallery->id }}" data-target="#item_list_carousel">
                                                        <img src="{{asset('assets/images/'.$gallery->photo)}}" class="img-fluid">
                                                    </a>
                                                </li>
                                                @php $c++; @endphp
                                                @endforeach
                                            @endif
                                        </ol>
                                    </div>
                                    --}}

                                    <!-- <div class="product-overlay bg-gradient-extra-midium-gray-transparent"></div> -->
                                    <div class="product-hover-bottom text-center padding-30px-tb">
                                        @include('includes.item_footer',['sitem' => $item])
                                    </div>
                                </div>
                            </a>
                            <!-- end product image -->

                            <!-- start product footer -->
                            @include('includes.item_footer_detials',['sitem' => $item])
                            <!-- end product footer -->
                        </div>
                    </div>
                    @endforeach
                @else
                    @foreach ($items as $item)
                        <div class="col-lg-12">
                            <div class="product-card product-list">
                                <div class="product-thumb" >
                                @if ($item->is_stock())

                                    <div class="product-badge
                                        @if($item->is_type == 'feature')
                                        bg-warning
                                        @elseif($item->is_type == 'new')
                                        bg-danger
                                        @elseif($item->is_type == 'top')
                                        bg-info
                                        @elseif($item->is_type == 'best')
                                        bg-dark
                                        @elseif($item->is_type == 'flash_deal')
                                        bg-success
                                        @endif
                                        ">{{  $item->is_type != 'undefine' ?  ucfirst(str_replace('_',' ',$item->is_type)) : ''   }}
                                    </div>
                                    @else
                                    <div class="product-badge bg-secondary border-default text-body
                                    ">{{__('out of stock')}}</div>
                                    @endif
                                    
                                    @if($item->previous_price && $item->previous_price !=0)
                                        <div class="product-badge product-badge2 bg-info"> -{{PriceHelper::DiscountPercentage($item)}}</div>
                                    @endif

                                    <div class="product-button-group">
                                        @include('includes.item_footer',['sitem' => $item])
                                    </div>
                                    
                                    <!-- Product Images -->
                                    <div class="listCatalog">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <img src="{{asset('assets/images/'.$item->thumbnail)}}">
                                            </div>
                                            @if($item->galleries)
                                                @foreach($item->galleries as $gallery)
                                                <div class="swiper-slide">
                                                    <img src="{{asset('assets/images/'.$gallery->photo)}}">
                                                </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-pagination"></div>
                                    </div>

                                    <!-- <img class="lazy" src="{{asset('assets/images/'.$item->thumbnail)}}" alt="Product"> -->

                                    <!-- End Product Images -->
                                    
                                   
                                </div>
                                    <div class="product-card-inner">
                                        <div class="product-card-body">
                                            @include('includes.item_footer_list_detials',['sitem' => $item])
                                        </div>


                                    </div>
                                </div>
                        </div>
                    @endforeach
                @endif
            @else
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4 class="h4 mb-0">{{ __('No Product Found') }}</h4>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
<!-- End default theme -->
{{--
<!-- Start harrison theme -->

        <ul
            class="product-listing shop-wrapper grid grid-loading grid-3col xl-grid-3col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-2col gutter-large text-center" id="main_div">
            <li class="grid-sizer"></li>
            <!-- start shop item -->
            @if($items->count() > 0)
                    @foreach ($items as $item)

                        <li class="grid-item wow animate__fadeIn">
                            <div class="product-box margin-25px-bottom xs-margin-15px-bottom">
                                @if ($item->is_stock())
                                    <div class="product-badge
                                        @if($item->is_type == 'feature')
                                        bg-warning
                                        @elseif($item->is_type == 'new')
                                        bg-danger
                                        @elseif($item->is_type == 'top')
                                        bg-info
                                        @elseif($item->is_type == 'best')
                                        bg-dark
                                        @elseif($item->is_type == 'flash_deal')
                                        bg-success
                                        @endif
                                        "> {{  $item->is_type != 'undefine' ?  ucfirst(str_replace('_',' ',$item->is_type)) : ''   }}
                                    </div>
                                @else
                                <div class="product-badge bg-secondary border-default text-body
                                ">{{__('out of stock')}}</div>
                                @endif

                                @if($item->previous_price && $item->previous_price !=0)
                                    <div class="product-badge product-badge2 bg-success"> -{{PriceHelper::DiscountPercentage($item)}}</div>
                                @endif
                                
                                <!-- start product image -->
                                <a href="{{route('front.product',$item->slug)}}">
                                    <div class="product-image border-radius-6px">
                                        <img src="{{asset('assets/images/'.$item->thumbnail)}}" alt="Product" />
                                    </div>
                                </a>
                                
                                <div class="product-overlay bg-gradient-extra-midium-gray-transparent"></div>
                                <div class="product-hover-bottom text-center padding-30px-tb">
                                    @include('includes.item_footer',['sitem' => $item])

                                    <a href="javascript:;" class="product-link-icon move-top-bottom" data-toggle="tooltip"
                                        data-placement="top" title="" data-original-title="Quick shop"><i
                                            class="feather icon-feather-zoom-in"></i></a>
                                    <a href="{{route('user.wishlist.store',$item->id)}}" class="product-link-icon move-top-bottom wishlist_store" data-toggle="tooltip"
                                        data-placement="top" title="" data-original-title="{{__('Add to Wishlist')}}"><i
                                            class="feather icon-feather-heart"></i></a>
                                </div>
                            </div>
                            <!-- end product image -->
                            <!-- start product footer -->
                            <div class="product-category">
                                <a href="{{route('front.catalog').'?category='.$item->category->slug}}">{{$item->category->name}}</a>
                            </div>
                            <div class="product-footer text-center gray-bg padding-10px-bottom">
                                <a href="{{route('front.product',$item->slug)}}"
                                    class="text-extra-dark-gray font-weight-500 d-inline-block">
                                    {{ strlen(strip_tags($item->name)) > $name_string_count ? substr(strip_tags($item->name), 0, 150) : strip_tags($item->name) }}
                                </a>
                                <div class="product-price text-medium">
                                    @if ($item->previous_price !=0)
                                    <del>{{PriceHelper::setPreviousPrice($item->previous_price)}}</del>
                                    @endif
                                    {{PriceHelper::grandCurrencyPrice($item)}}
                                </div>
                            </div>
                            <!-- end product footer -->
                        </li>

                    @endforeach
            @else
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4 class="h4 mb-0">{{ __('No Product Found') }}</h4>
                        </div>
                    </div>
                </div>
            @endif
            <!-- end shop item -->

        </ul>

<!-- End harrison theme -->
<br>
--}}
        <!-- Pagination-->
        <div class="row mt-15" id="item_pagination">
            <div class="col-lg-12 text-center">
                {{$items->links()}}
            </div>
        </div>

        <!-- <script type="text/javascript" src="{{asset('assets/front/js/catalog.js')}}"></script> -->

@push('scripts')
<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script> -->

<!-- <script>
    $('.item_list_carousel').each(function(){
        $(this).carousel({
            interval: 10000
        })
    })
    $('.item_list_carousel').carousel({
        interval: 2000
    })
</script> -->
    <script>
        $(document).ready(function() {
            let country = $('#country');
            let state_sel = $('#state');
            let state_group = $('#state_group');
            let city_sel = $('#city');
            let city_group = $('#city_group');
            let url = '{{ url("/") }}';

            country.change(function() {
                let selectedCountry = $(this);
                var action = $('option:selected', selectedCountry).attr('action');
                let html = `<select class="form-control margin-12px-bottom" name="state" id="state" required><option value="">State *</option>`;
                $('#city').empty().append(`<option value="">City *</option>`);
                
                fetch(action)
                    .then(async response => {
                        //handle response
                        if(response.status == 200) {
                            var data = await response.json();
                            
                            if(data.states.length > 0) {
                                data.states.forEach(state => {
                                    html += `<option value="${state.name}" action="${url}/all/${state.id}/cities">${state.name}</option>`;
                                })
                                html += "</select>";
                            } else {
                                html = `<input class="form-control margin-12px-bottom" name="state" type="text" id="state" placeholder="State *" value="" required="">`;
                                city_html = `<input class="form-control" name="city" type="text" id="city" placeholder="City *" value="" required="">`;
                                city_group.empty().append(city_html);
                            }
                        }
                        state_group.empty().append(html);
                    })
                    .catch(error => {
                        //handle error
                    });
            });

            // state_sel.change(function() {
            $(document).on('change', '#state', function(){
                let selectedState = $(this);

                var action = $('option:selected', selectedState).attr('action');
                let html = `<select class="form-control margin-12px-bottom" name="city" id="city" required><option value="">City *</option>`;

                fetch(action)
                    .then(async response => {
                        //handle response
                        if(response.status == 200) {
                            var data = await response.json();
                            if(data.cities.length > 0) {
                                data.cities.forEach(city => {
                                    html += `<option value="${city.name}">${city.name}</option>`;
                                })
                                html += "<option value='Other'>Other</option></select>";
                            } else {
                                html = `<input class="form-control margin-12px-bottom" name="city" type="text" id="city" placeholder="City *" value="" required="">`;  
                            }
                            city_group.empty().append(html);
                        }
                    })
                    .catch(error => {
                        //handle error
                    });
            });

            $(document).on('change', '#city', function(){
                
                if($(this).val() == "Other") {
                    $(this).attr('name', 'city_old');
                    html = `<input class="form-control margin-12px-bottom" name="city" type="text" id="other_city" placeholder="City *" value="" required="">`;  
                    $('#city_group').append(html);
                } else {
                    $(this).attr('name', 'city');
                    $('#other_city').remove();
                }
            });
        })
    </script>
@endpush

