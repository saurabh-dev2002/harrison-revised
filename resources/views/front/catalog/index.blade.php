@extends('master.front')
@section('meta')
<meta name="keywords" content="
    @if(isset($category->meta_keywords) && !empty($category->meta_keywords))
      {{$category->meta_keywords}}
    @else  
    {{$setting->meta_keywords}}
    @endif
    ">
  <meta name="description" content="@if(isset($category->meta_descriptions) && !empty($category->meta_descriptions)){{$category->meta_descriptions}}@else{{$setting->meta_description}}@endif">
@endsection
@section('title')
    @if(isset($category->meta_title) && !empty($category->meta_title))
      {{$category->meta_title}}
    @else  
      {{__('Products')}}
    @endif
@endsection

@section('content')
  <!-- Page Title-->
  @include('includes.title', ['banner' => ($category_info)?$category_info->banner:null, 'title'=>($category_info)?$category_info->name:'Shop'])

<!-- Start default them -->
<style>
  .form-wrapper-inner .search-form-box {
      position: relative;
  }
  .form-wrapper-inner .search-form-inner .search-button {
      color: #232323;
      bottom: 30px;
      position: absolute;
  }
  
  .form-wrapper-inner .search-form-inner  .search-button {
    font-size: 16px;
    right: 15px;
    cursor: pointer;
    display: flex;
    align-items: center;
  }

</style>
  <!-- Page Content-->
    <div class="container padding-bottom-3x mt-5 mb-1">
       
      <div class="row g-3">
        <div class="col-lg-9 order-lg-2">

            @if(isset($_GET['search']) && !empty($_GET['search']))
            <div class="form-wrapper-inner">
                <form role="search" class="search-form-inner" method="get" class="" action="{{route('front.catalog')}}" id="header_search_form">
                    <div class="search-form-box">
                        <input class="search-input alt-font"  data-target="{{route('front.search.suggest')}}" name="search" placeholder="Enter your keywords..." autocomplete="on" value="{{ $_GET['search']??'' }}">
                        <button type="submit" class="search-button">
                            <i class="feather icon-feather-search" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
            @endif

              <div class="shop-top-filter-wrapper">
                  <div class="row">
                      <div class="col-md-12 gd-text-sm-center">
                          <div class="sptfl">
                              <!-- <div class="quickFilter">
                                  <h4 class="quickFilter-title"><i class="fas fa-filter"></i>{{__('Quick filter')}}</h4>
                                  <ul id="quick_filter">
                                      <li><a datahref=""><i class="icon-chevron-right pr-2"></i>{{__('All products')}} </a></li>
                                      <li class=""><a href="javascript:;" data-href="feature"><i class="icon-chevron-right pr-2"></i>{{__('Featured products')}} </a></li>
                                      <li class=""><a href="javascript:;" data-href="best"><i class="icon-chevron-right pr-2"></i>{{__('Best sellers')}} </a></li>
                                      <li class=""><a href="javascript:;" data-href="top"><i class="icon-chevron-right pr-2"></i>{{__('Top rated')}} </a></li>
                                      <li class=""><a href="javascript:;" data-href="new"><i class="icon-chevron-right pr-2"></i>{{__('New Arrival')}} </a></li>
                                  </ul>
                              </div> -->
                              <div class="shop-sorting">
                                  <label for="sorting">{{__('Sort by')}}:</label>
                                  <select class="form-control" id="sorting">
                                  <option value="">{{__('All Products')}}</option>
                                  <option value="low_to_high" {{request()->input('low_to_high') ? 'selected' : ''}}>{{__('Low - High Price')}}</option>
                                  <option value="high_to_low" {{request()->input('high_to_low') ? 'selected' : ''}}>{{__('High - Low Price')}}</option>
                                  </select><span class="text-muted">{{__('Showing')}}:</span><span>1 - {{$setting->view_product}} {{__('items')}}</span>
                              </div>

                              <div class="shop-view"><a class="list-view {{Session::has('view_catalog') && Session::get('view_catalog') == 'grid' ? 'active' : ''}} " data-step="grid" href="javascript:;" data-href="{{route('front.catalog').'?view_check=grid'}}"><i class="fas fa-th-large"></i></a>
                              <a class="list-view {{Session::has('view_catalog') && Session::get('view_catalog') == 'list' ? 'active' : ''}}" href="javascript:;" data-step="list" data-href="{{route('front.catalog').'?view_check=list'}}"><i class="fas fa-list"></i></a>
                          </div>


                          </div>                         
                      </div>
                      <!-- <div class="col-md-2 gd-text-sm-center">
                          
                      </div> -->
                    
                  </div>
              </div>

        <div id="list_view_ajax">
          @include('front.catalog.catalog')
        </div>
                  
        </div>

        <!-- Sidebar          -->
        <div class="col-lg-3 order-lg-1">
          <div class="sidebar-toggle position-left"><i class="icon-filter"></i></div>
          <aside class="sidebar sidebar-offcanvas position-left"><span class="sidebar-close"><i class="icon-x"></i></span>
            <!-- Widget Categories-->
            <section class="widget widget-categories card rounded p-4">
              <h3 class="widget-title">{{__('Shop Categories')}}</h3>
              <ul id="category_list" class="category-scroll cat_title">
                  @foreach ($categories as $getcategory)
                    <li class="has-children  {{isset($category) && $category->id == $getcategory->id ? 'expanded active' : ''}} ">
                      <a class="" href="{{ route('front.category', $getcategory->slug) }}">{{$getcategory->name}}</a>

                      <ul id="subcategory_list">
                          @foreach ($getcategory->subcategory as $getsubcategory)
                            <li class="{{isset($subcategory) && $subcategory->id == $getsubcategory->id ? 'active' : ''}}">
                              <a class="" href="{{ route('front.category', $getsubcategory->slug) }}">{{$getsubcategory->name}}</a>

                              <ul id="childcategory_list">
                                  @foreach ($getsubcategory->childcategory as $getchildcategory)
                                  <li class="{{isset($childcategory) && $getchildcategory->id == $getchildcategory->id ? 'active' : ''}}">
                                    <a class="" href="{{ route('front.category', $getchildcategory->slug) }}">{{$getchildcategory->name}}</a>

                                  </li>
                                  @endforeach
                              </ul>
                            </li>
                          @endforeach
                      </ul>
                    </li>
                  @endforeach
                {{--
                  @foreach ($categories as $getcategory)
                  <li class="has-children  {{isset($category) && $category->id == $getcategory->id ? 'expanded active' : ''}} ">
                    <a class="category_search" href="javascript:;"  data-href="{{$getcategory->slug}}">{{$getcategory->name}}</a>

                      <ul id="subcategory_list">
                          @foreach ($getcategory->subcategory as $getsubcategory)
                          <li class="{{isset($subcategory) && $subcategory->id == $getsubcategory->id ? 'active' : ''}}">
                            <a class="subcategory" href="javascript:;" data-href="{{$getsubcategory->slug}}">{{$getsubcategory->name}}</a>

                            <ul id="childcategory_list">
                              @foreach ($getsubcategory->childcategory as $getchildcategory)
                              <li class="{{isset($childcategory) && $getchildcategory->id == $getchildcategory->id ? 'active' : ''}}">
                                <a class="childcategory" href="javascript:;" data-href="{{$getchildcategory->slug}}">{{$getchildcategory->name}}</a>

                              </li>
                              @endforeach
                          </ul>
                          </li>
                          @endforeach
                      </ul>
                    </li>
                  @endforeach
                --}}
              </ul>
            </section>

            @if ($setting->is_range_search == 1)
                  <!-- Widget Price Range-->
            <section class="widget widget-categories card rounded p-4">
              <h3 class="widget-title">{{ __('Filter by Price') }}</h3>
              <form class="price-range-slider" method="post" data-start-min="{{request()->input('minPrice') ? request()->input('minPrice') : '0'}}" data-start-max="{{request()->input('maxPrice') ? request()->input('maxPrice') : $setting->max_price}}" data-min="0" data-max="{{$setting->max_price}}" data-step="5">
                <div class="ui-range-slider"></div>
                <footer class="ui-range-slider-footer">
                <div class="column">
                    <div class="ui-range-values">
                      <div class="ui-range-value-min">
                        <sp style="color:#d2ae6d;">Price: </sp>{{PriceHelper::setCurrencySign()}}
                        <span class="min_price"></span>
                        <input type="hidden">
                      </div>-
                      <div class="ui-range-value-max">{{PriceHelper::setCurrencySign()}}
                        <span class="max_price"></span>
                        <input type="hidden">
                      </div>
                    </div>
                  </div>
                  <div class="column">
                    <button class="btn btn-primary btn-sm" id="price_filter" type="button"><span>{{__('Filter')}}</span></button>
                  </div>
                 
                </footer>
              </form>
            </section>
            @endif

            {{--
            @if ($setting->is_attribute_search == 1)
              @foreach ($attrubutes as $attrubute)
            
                <section class="widget widget-categories card rounded p-4">
                  <h3 class="widget-title">{{ __('Filter by') }} {{$attrubute->name}}</h3>
                  @foreach ($options as $option)
                    @if ($attrubute->keyword == $option->attribute->keyword)
                      <div class="custom-control custom-checkbox">
                        <input class="custom-control-input option" {{isset($subcategory) && $subcategory->id == $option->id ? 'checked' : ''}}   type="checkbox" value="{{$option->name}}" id="{{$attrubute->id}}{{$option->name}}">
                        <label class="custom-control-label" for="{{$attrubute->id}}{{$option->name}}">{{$option->name}}<span class="text-muted"></span></label>
                      </div>  
                    @endif
                  @endforeach
                </section>
              @endforeach
            @endif
            --}}

            <!-- Widget Brand Filter-->
            <!-- <section class="widget widget-categories card rounded p-4">
              <h3 class="widget-title">{{__('Filter by Brand')}}</h3>
              <div class="custom-control custom-checkbox">
                <input class="custom-control-input brand-select" type="checkbox" value="" id="all-brand">
                <label class="custom-control-label" for="all-brand">{{__('All Brands')}}
                <span class="text-muted"></span>
                </label>
              </div>
              @foreach ($brands as $getbrand)
              <div class="custom-control custom-checkbox">
                  <input class="custom-control-input brand-select" {{isset($brand) && $brand->id == $getbrand->id ? 'checked' : ''}} type="checkbox" value="{{$getbrand->slug}}" id="{{$getbrand->slug}}">
                  <label class="custom-control-label" for="{{$getbrand->slug}}">{{$getbrand->name}}
                  <span class="text-muted"></span>
                  </label>
                </div>
              @endforeach
            </section> -->


          </aside>
        </div>
      </div>
    </div>


<!-- End default theme -->
{{--
<!-- Start harrison theme -->
<section class="shopping-left-side-bar ">
    <div class="container">
        <div class="row">
            <div
                class="col-12 col-lg-9 col-md-8 shopping-content padding-55px-left md-padding-15px-left sm-margin-30px-bottom" id="list_view_ajax">
                @include('front.catalog.catalog')
            </div>
            <!-- start sidebar -->
            <aside class="col-12 col-lg-3 col-md-4 shopping-sidebar">
              @if(isset($category_info) && !empty($category_info))
                <div class="border-bottom border-color-medium-gray margin-2-rem-bottom wow animate__fadeIn">
                    <span
                        class="shop-title alt-font font-weight-500 text-extra-dark-gray d-block margin-10px-bottom margin-20px-top">
                        {{ $category_info->name }}
                      </span>
                    <p> {{ $category_info->description }} </p>
                </div>
                @endif
                <div class="border-bottom border-color-medium-gray margin-3-rem-bottom wow animate__fadeIn">
                    <span
                        class="shop-title alt-font font-weight-500 text-extra-dark-gray d-block margin-20px-bottom">
                        {{ __('Filter by Price') }}
                      </span>
                      <form class="price-range-slider" method="post" data-start-min="{{request()->input('minPrice') ? request()->input('minPrice') : '0'}}" data-start-max="{{request()->input('maxPrice') ? request()->input('maxPrice') : $setting->max_price}}" data-min="0" data-max="{{$setting->max_price}}" data-step="5">
                        <span class="price-filter d-block margin-10px-top"></span>
                        <div class="price-filter-details">
                            <button type="button" class="btn-filter btn" id="price_filter">Filter</button>
                            <span class="price-filter-amount">
                                <label class="mb-0" for="price-amount">Price:</label>
                                <input type="text" class="price-amount mb-0" id="price-amount" readonly>
                                <span class="min_price d-none"></span>
                                <span class="max_price d-none"></span>
                            </span>
                        </div>
                      </form>
                </div>
                <div class="wow animate__fadeIn">
                    <span
                        class="shop-title alt-font font-weight-500 text-extra-dark-gray d-block margin-20px-bottom">Product tags</span>
                    <div class="tag-cloud d-inline-block margin-10px-top">
                        <a href="#">Manor Handleset</a>
                        <a href="#" class="bg-smoky-black text-white">Legacy Series</a>
                        <a href="#">Handleset</a>
                        <a href="#">Premium Handleset</a>
                        <a href="#">Economy SS Handleset</a>
                        <a href="#">Alumunex Handleset</a>
                        <a href="#">MS Collection</a>
                        <a href="#">Handleset</a>
                        <a href="#">Projecto Handleset</a>
                        <a href="#">Collect'e’ De chrome</a>
                        <a href="#">Handleset</a>
                        <a href="#">Collection Handleset</a>
                        <a href="#">SS Handleset (C&L Type)</a>
                        <a href="#">Super Saver</a>
                        <a href="#">Handleset</a>
                        <a href="#">Brass Collection</a>
                        <a href="#">Handleset</a>
                    </div>
                </div>
            </aside>
            <!-- end sidebar -->
        </div>
    </div>
</section>
<!-- End harrison theme -->
--}}

      <form id="search_form" class="d-none" action="{{route('front.catalog')}}" method="GET">

      <input type="text" name="minPrice" id="minPrice" value="{{request()->input('minPrice') ? request()->input('minPrice') : ''}}">
        <input type="text" name="maxPrice" id="maxPrice" value="{{request()->input('maxPrice') ? request()->input('maxPrice') : ''}}">
        <input type="text" name="brand" id="brand" value="{{isset($brand) ? $brand->slug : ''}}">
        <input type="text" name="category" id="category" value="{{isset($_GET['category']) ? rawurldecode($_GET['category']) : ''}}">
        <input type="text" name="subcategory" id="subcategory" value="{{isset($_GET['subcategory']) ? rawurldecode($_GET['subcategory']) : ''}}">
        <input type="text" name="childcategory" id="childcategory" value="{{isset($_GET['childcategory']) ? rawurldecode($_GET['childcategory']) : ''}}">
        <input type="text" name="quick_filter" id="quick_filter" value="">
        <input type="text" name="page" id="page" value="{{isset($page) ? $page : ''}}">
        <input type="text" name="attribute" id="attribute" value="{{isset($attribute) ? $attribute : ''}}">
        <input type="text" name="option" id="option" value="{{isset($selected_options) ? $selected_options : ''}}">
        <input type="text" name="sorting" id="sorting" value="{{isset($sorting) ? $sorting : ''}}">
        <input type="text" name="view_check" id="view_check" value="{{isset($view_check) ? $view_check : ''}}">

        <button type="submit" id="search_button" class="d-none"></button>
    </form>
@endsection

