
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
@if (url()->current() == route('front.index'))
<title>@yield('hometitle')</title>
@else
<title>{{$setting->title}} -@yield('title')</title>
@endif

<!-- SEO Meta Tags-->
@yield('meta')
<meta name="author" content="{{$setting->title}}">
<meta name="distribution" content="web">
<!-- Mobile Specific Meta Tag-->
<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1" />

<meta name="google-site-verification" content="ZcP2l02AWG8u4qPyxWgoMKv11WmMe5g650OzloY38ME" />

<!-- Favicon Icons-->
<link rel="icon" type="image/png" href="{{asset('assets/images/'.$setting->favicon)}}">
<link rel="apple-touch-icon" href="{{asset('assets/images/'.$setting->favicon)}}">
<link rel="apple-touch-icon" sizes="152x152" href="{{asset('assets/images/'.$setting->favicon)}}">
<link rel="apple-touch-icon" sizes="180x180" href="{{asset('assets/images/'.$setting->favicon)}}">
<link rel="apple-touch-icon" sizes="167x167" href="{{asset('assets/images/'.$setting->favicon)}}">
<!-- Vendor Styles including: Bootstrap, Font Icons, Plugins, etc.-->
<link rel="stylesheet" media="screen" href="{{asset('assets/front/css/plugins.min.css')}}">

@yield('styleplugins')

@stack('styles')
<style>
    body{
        padding:0px!important;
    }
    .swiper-new-css{
        height: 716px !important;
    }
</style>
@if(!request()->is('/'))
<!-- Theme css-->
<link id="mainStyles" rel="stylesheet" media="screen" href="{{asset('assets/front/css/styles.min.css?v=1')}}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />

<!-- End theme css -->
@endif
<!-- Harrison css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/harrison/css/font-icons.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/harrison/css/theme-vendors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/harrison/css/style.css?v=2') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/harrison/css/nice-select.css') }}">
    <link rel="stylesheet" media="screen" href="{{asset('assets/front/css/custom.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/harrison/css/responsive.css') }}">
    <link id="mainStyles" rel="stylesheet" media="screen" href="{{asset('assets/front/css/responsive.css')}}">

<!-- Harrison -->

<!-- Color css -->
<!-- <link href="{{ asset('assets/front/css/color.php?primary_color=').str_replace('#','',$setting->primary_color) }}" rel="stylesheet"> -->

<!-- Modernizr-->
<!-- <script src="{{asset('assets/front/js/modernizr.min.js')}}"></script> -->

@if (DB::table('languages')->where('is_default',1)->first()->rtl == 1)
    <link rel="stylesheet" href="{{asset('assets/front/css/rtl.css')}}">
@endif
<style>
    {{$setting->custom_css}}
</style>
{{-- Google AdSense Start --}}
@if ($setting->is_google_adsense == '1')
    {!! $setting->google_adsense !!}
@endif
{{-- Google AdSense End --}}

{{-- Google AnalyTics Start --}}
@if ($setting->is_google_analytics == '1')
    {!! $setting->google_analytics !!}
@endif
{{-- Google AnalyTics End --}}

{{-- Facebook pixel  Start --}}
@if ($setting->is_facebook_pixel == '1')
    {!! $setting->facebook_pixel !!}
@endif
{{-- Facebook pixel End --}}


<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-N8H572F');</script>
<!-- End Google Tag Manager -->

</head>

@php
 function checkAnnouncement($setting) {
    $status = false;

    if($setting->is_announcement):
        $status = true;
    endif;

    if(!empty($setting->announcement_start)) {
        $status = false;

        if(date('Y-m-d') >= $setting->announcement_start):
            $status = true;
        endif;
    }

    if(!empty($setting->announcement_end)) {
        $status = false;

        if(date('Y-m-d') < $setting->announcement_end):
            $status = true;
        endif;
    }

    return $status;
 }
@endphp

<!-- Body-->
<body data-mobile-nav-style="classic" class="@if(str_contains(url()->current(), 'user')) user_profile @endif">


<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N8H572F"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


<!-- Preloader Start -->
@if ($setting->is_loader == 1)
<div id="preloader">
    <img src="{{ asset('assets/images/'.$setting->loader) }}" alt="{{ __('Loading...') }}">
</div>
@endif

<!-- Preloader endif -->

{{--
<!-- Theme Header-->
<header class="site-header navbar-sticky">
    <div class="menu-top-area">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="t-m-s-a">
                        <a class="track-order-link" href="{{route('front.order.track')}}"><i class="icon-map-pin"></i>{{ __('Track Order') }}</a>
                        <a class="track-order-link compare-mobile d-lg-none" href="{{route('fornt.compare.index')}}">{{ __('Compare') }}</a>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="right-area">

                        <a class="track-order-link wishlist-mobile d-inline-block d-lg-none" href="{{route('user.wishlist.index')}}"><i class="icon-heart"></i>{{ __('Wishlist') }}</a>

                        <div class="t-h-dropdown ">
                            <a class="main-link" href="#">{{ __('Currency') }}<i class="icon-chevron-down"></i></a>
                            <div class="t-h-dropdown-menu">
                                @foreach (DB::table('currencies')->get() as $currency)
                                    <a class="{{Session::get('currency') == $currency->id ? 'active' : ($currency->is_default == 1 && !Session::has('currency') ? 'active' : '')}}" href="{{route('front.currency.setup',$currency->id)}}"><i class="icon-chevron-right pr-2"></i>{{$currency->name}}</a>
                                @endforeach
                            </div>
                        </div>

                        <div class="login-register ">
                            @if(!Auth::user())
                            <a class="track-order-link mr-0" href="{{route('user.login')}}">
                            {{__('Login/Register')}}
                            </a>
                            @else
                            <div class="t-h-dropdown">
                                <div class="main-link">
                                    <i class="icon-user pr-2"></i> <span class="text-label">{{Auth::user()->first_name}}</span>
                                </div>
                                <div class="t-h-dropdown-menu">
                                    <a href="{{route('user.dashboard')}}"><i class="icon-chevron-right pr-2"></i>{{ __('Dashboard') }}</a>
                                    <a href="{{route('user.logout')}}"><i class="icon-chevron-right pr-2"></i>{{ __('Logout') }}</a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  <!-- Topbar-->

    <div class="topbar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="d-flex justify-content-between">
                        <!-- Logo-->
                        <div class="site-branding"><a class="site-logo align-self-center" href="{{route('front.index')}}"><img src="{{asset('assets/images/'.$setting->logo)}}" alt="{{$setting->title}}"></a></div>
                        <!-- Search / Categories-->
                        <div class="search-box-wrap d-none d-lg-block d-flex">
                        <div class="search-box-inner align-self-center">
                            <div class="search-box d-flex">
                                <select name="category" id="category_select" class="categoris">
									<option value="">{{__('All')}}</option>
                                    @foreach (DB::table('categories')->whereStatus(1)->get() as $category)
                                    <option value="{{$category->slug}}">{{$category->name}}</option>
                                    @endforeach
									</select>
                                <form class="input-group" id="header_search_form" action="{{route('front.catalog')}}" method="get">
                                    <input type="hidden" name="category" value="" id="search__category">
                                    <span class="input-group-btn">
                                    <button type="submit"><i class="icon-search"></i></button>
                                    </span>
                                    <input class="form-control" type="text" data-target="{{route('front.search.suggest')}}" id="__product__search" name="search" placeholder="{{__('Search by product name')}}">
                                    <div class="serch-result d-none">
                                        <!-- search result  -->
                                    </div>
                                </form>
                            </div>
                        </div>
                            <span class="d-block d-lg-none close-m-serch"><i class="icon-x"></i></span>
                        </div>
                        <!-- Toolbar-->
                        <div class="toolbar d-flex">

                        <div class="toolbar-item close-m-serch visible-on-mobile"><a href="#">
                            <div>
                                <i class="icon-search"></i>
                            </div>
                            </a>
                        </div>
                        <div class="toolbar-item visible-on-mobile mobile-menu-toggle"><a href="#">
                            <div><i class="icon-menu"></i><span class="text-label">{{__('Menu')}}</span></div>
                            </a>
                        </div>

                        <div class="toolbar-item hidden-on-mobile"><a href="{{route('fornt.compare.index')}}">
                            <div><span class="compare-icon"><i class="icon-repeat"></i><span class="count-label compare_count">{{Session::has('compare') ? count(Session::get('compare')) : '0'}}</span></span><span class="text-label">{{ __('Compare') }}</span></div>
                            </a>
                        </div>
                        @if(Auth::check())
                        <div class="toolbar-item hidden-on-mobile"><a href="{{route('user.wishlist.index')}}">
                            <div><span class="compare-icon"><i class="icon-heart"></i><span class="count-label wishlist_count">{{Auth::user()->wishlists->count()}}</span></span><span class="text-label">{{__('Wishlist')}}</span></div>
                            </a>
                        </div>
                        @else
                        <div class="toolbar-item hidden-on-mobile"><a href="{{route('user.wishlist.index')}}">
                          <div><span class="compare-icon"><i class="icon-heart"></i></span><span class="text-label">{{__('Wishlist')}}</span></div>
                          </a>
                      </div>
                        @endif
                        <div class="toolbar-item">
                            <a href="{{route('front.cart')}}">
                                <div>
                                    <span class="cart-icon">
                                        <i class="icon-shopping-cart"></i>
                                        <span class="count-label cart_count">{{Session::has('cart') ? count(Session::get('cart')) : '0'}} </span>
                                    </span>
                                    <span class="text-label">{{ __('Cart') }}</span>
                                </div>
                            </a>
                            <div class="toolbar-dropdown cart-dropdown widget-cart  cart_view_header" id="header_cart_load" data-target="{{route('front.header.cart')}}">
                                @include('includes.header_cart')
                            </div>
                        </div>
                        </div>

                        <!-- Mobile Menu-->
                        <div class="mobile-menu">
                            <!-- Slideable (Mobile) Menu-->
                            <div class="mm-heading-area">
                                <h4>{{ __('Navigation') }}</h4>
                                <div class="toolbar-item visible-on-mobile mobile-menu-toggle mm-t-two">
                                    <a href="#">
                                        <div> <i class="icon-x"></i></div>
                                    </a>
                                </div>
                            </div>
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation99">
                                  <span class="active" id="mmenu-tab" data-bs-toggle="tab" data-bs-target="#mmenu"  role="tab" aria-controls="mmenu" aria-selected="true">{{ __('Menu') }}</span>
                                </li>
                                <li class="nav-item" role="presentation99">
                                  <span class="" id="mcat-tab" data-bs-toggle="tab" data-bs-target="#mcat"  role="tab" aria-controls="mcat" aria-selected="false">{{ __('Category') }}</span>
                                </li>
                              </ul>
                              <div class="tab-content p-0" >
                                <div class="tab-pane fade show active" id="mmenu" role="tabpanel" aria-labelledby="mmenu-tab">
                                    <nav class="slideable-menu">
                                        <ul>
                                            <li class="{{ request()->routeIs('front.index') ? 'active' : '' }}"><a href="{{route('front.index')}}"><i class="icon-chevron-right"></i>{{__('Home')}}</a></li>
                                            @if ($setting->is_shop == 1)
                                            <li class="{{ request()->routeIs('front.catalog*')  ? 'active' : '' }}"><a href="{{route('front.catalog')}}"><i class="icon-chevron-right"></i>{{__('Shop')}}</a></li>
                                            @endif
                                            @if ($setting->is_campaign == 1)
                                            <li class="{{ request()->routeIs('front.campaign')  ? 'active' : '' }}"><a href="{{route('front.campaign')}}"><i class="icon-chevron-right"></i>{{__('Campaign')}}</a></li>
                                            @endif
                                            @if ($setting->is_brands == 1)
                                            <li class="{{ request()->routeIs('front.brand')  ? 'active' : '' }}"><a href="{{route('front.brand')}}"><i class="icon-chevron-right"></i>{{__('Brand')}}</a></li>
                                            @endif

                                            @if ($setting->is_blog == 1)
                                            <li class="{{ request()->routeIs('front.blog*') ? 'active' : '' }}"><a href="{{route('front.blog')}}"><i class="icon-chevron-right"></i>{{__('Blog')}}</a></li>
                                            @endif
                                            <li class="t-h-dropdown">
                                                <a class="" href="#"><i class="icon-chevron-right"></i>{{__('Pages')}} <i class="icon-chevron-down"></i></a>
                                                <div class="t-h-dropdown-menu">
                                                    @if ($setting->is_faq == 1)
                                                    <a class="{{ request()->routeIs('front.faq*') ? 'active' : '' }}" href="{{route('front.faq')}}"><i class="icon-chevron-right pr-2"></i>{{__('Faq')}}</a>
                                                    @endif
                                                    @foreach (DB::table('pages')->wherePos(0)->orwhere('pos',2)->get() as $page)
                                                    <a class="{{request()->url() == route('front.page',$page->slug) ? 'active' : ''}} " href="{{route('front.page',$page->slug)}}"><i class="icon-chevron-right pr-2"></i>{{$page->title}}</a>
                                                    @endforeach
                                                </div>
                                            </li>

                                        @if ($setting->is_contact == 1)
                                            <li class="{{ request()->routeIs('front.contact') ? 'active' : '' }}"><a href="{{route('front.contact')}}"><i class="icon-chevron-right"></i>{{__('Contact')}}</a></li>
                                        @endif
                                        </ul>
                                    </nav>
                                </div>
                                <div class="tab-pane fade" id="mcat" role="tabpanel" aria-labelledby="mcat-tab">
                                    <nav class="slideable-menu">
                                        @include('includes.mobile-category')
                                    </nav>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  </div>

  <!-- Navbar-->
  <div class="navbar">
        <div class="container">
            <div class="row g-3 w-100">
                <div class="col-lg-3">
                    @include('includes.categories')
                </div>
                <div class="col-lg-9 d-flex justify-content-between">
                    <div class="nav-inner">
                        <nav class="site-menu">
                            <ul>
                                <li class="{{ request()->routeIs('front.index') ? 'active' : '' }}"><a href="{{route('front.index')}}">{{__('Home')}}</a></li>
                                @if ($setting->is_shop == 1)
                                <li class="{{ request()->routeIs('front.catalog*')  ? 'active' : '' }}"><a href="{{route('front.catalog')}}">{{__('Shop')}}</a></li>
                                @endif
                                @if ($setting->is_campaign == 1)
                                <li class="{{ request()->routeIs('front.campaign')  ? 'active' : '' }}"><a href="{{route('front.campaign')}}">{{__('Campaign')}}</a></li>
                                @endif
                                @if ($setting->is_brands == 1)
                                <li class="{{ request()->routeIs('front.brand')  ? 'active' : '' }}"><a href="{{route('front.brand')}}">{{__('Brand')}}</a></li>
                                @endif
                                @if ($setting->is_blog == 1)
                                <li class="{{ request()->routeIs('front.blog*') ? 'active' : '' }}"><a href="{{route('front.blog')}}">{{__('Blog')}}</a></li>
                                @endif

                                <li class="t-h-dropdown">
                                    <a class="main-link" href="#">{{__('Pages')}} <i class="icon-chevron-down"></i></a>
                                    <div class="t-h-dropdown-menu">
                                        @if ($setting->is_faq == 1)
                                        <a class="{{ request()->routeIs('front.faq*') ? 'active' : '' }}" href="{{route('front.faq')}}"><i class="icon-chevron-right pr-2"></i>{{__('Faq')}}</a>
                                        @endif
                                        @foreach (DB::table('pages')->wherePos(0)->orwhere('pos',2)->get() as $page)
                                        <a class="{{request()->url() == route('front.page',$page->slug) ? 'active' : ''}} " href="{{route('front.page',$page->slug)}}"><i class="icon-chevron-right pr-2"></i>{{$page->title}}</a>
                                        @endforeach
                                    </div>
                                </li>

                              @if ($setting->is_contact == 1)
                                <li class="{{ request()->routeIs('front.contact') ? 'active' : '' }}"><a href="{{route('front.contact')}}">{{__('Contact')}}</a></li>
                              @endif
                            </ul>
                        </nav>

                    </div>
                    @php
                        $free_shipping = DB::table('shipping_services')->whereStatus(1)->whereIsCondition(1)->first()
                    @endphp

                </div>
            </div>
        </div>
    </div>

</header>
--}}
<!-- Page Content-->

<!-- Harrison Header -->
<header class="">
    <!-- start navigation -->
        <nav id="mainNavbar"
            class="navbar navbar-expand-lg  navbar-dark bg-transparent header-dark navbar-boxed header-reverse-scroll mobile-top-space">
            <div class="container-fluid nav-header-container">
                <div class="col-5 col-lg-1 pl-lg-0 pr-lg-0 mr-auto mr-lg-0">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        <img src="{{ asset('assets/harrison/images/logo.png') }}" data-at2x="{{ asset('assets/harrison/images/logo.png') }}" alt="" class="default-logo">
                        <img src="{{ asset('assets/harrison/images/logo.png') }}" data-at2x="{{ asset('assets/harrison/images/logo.png') }}" alt="" class="alt-logo">
                        <img src="{{ asset('assets/harrison/images/logo.png') }}" data-at2x="{{ asset('assets/harrison/images/logo.png') }}" class="mobile-logo" alt="">
                    </a>
                </div>
                <div class="col-auto col-lg-10 menu-order text-center">
                    <button class="navbar-toggler float-right" type="button" data-toggle="collapse"
                        data-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                        <ul class="navbar-nav">
                            <!-- <li class="nav-item">
                                <a href="{{ url('/') }}" class="nav-link">Home</a>
                            </li> -->

                            <li class="nav-item dropdown simple-dropdown">
                                <a href="#" class="nav-link" data-toggle="dropdown">About Us <i
                                        class="fas fa-angle-down dropdown-toggle"></i></a>
                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <ul class="dropdown-menu" role="menu">
                                    <li class="dropdown"><a href="{{ route('corporateOverview') }}">Corporate Overview</a></li>
                                    <li class="dropdown"><a href="{{ route('missionVision') }}">Mission & Vision</a></li>
                                    <!-- <li class="dropdown"><a href="#">Message From CEO </a></li> -->
                                    <li class="dropdown"><a href="{{ route('ourClient') }}">Our Clients</a></li>
                                    <li class="dropdown"><a href="{{ route('milestones') }}">Milestones</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown simple-dropdown">
                                <a href="#" class="nav-link" data-toggle="dropdown">Achievements <i
                                        class="fas fa-angle-down dropdown-toggle"></i></a>
                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <ul class="dropdown-menu" role="menu">
                                    <li class="dropdown"><a href="{{ route('awards') }}">Awards and Recognition</a></li>
                                    <!-- <li class="dropdown"><a href="{{ route('newsMedia') }}">News & Media</a></li> -->
                                </ul>
                            </li>

                            <li class="nav-item dropdown simple-dropdown">
                                <a href="#" class="nav-link" data-toggle="dropdown">Dealer Centre <i
                                        class="fas fa-angle-down dropdown-toggle"></i></a>
                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <ul class="dropdown-menu" role="menu">
                                    <!-- <li class="dropdown"><a href="#">Dealer Locator</a></li> -->
                                    <li class="dropdown"><a href="{{ route('form.become-a-dealer') }}">Become a Partner</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown simple-dropdown">
                                <a href="#" class="nav-link" data-toggle="dropdown">Architects & Designers <i
                                        class="fas fa-angle-down dropdown-toggle"></i></a>
                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <ul class="dropdown-menu" role="menu">
                                    <li class="dropdown"><a href="{{ route('form.architect-and-designer-connect') }}">Connect Now</a></li>
                                    <li class="dropdown"><a href="{{ route('form.become-a-associate') }}">Become an Associate</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown simple-dropdown">
                                <a href="#" class="nav-link" data-toggle="dropdown">Gallery <i
                                        class="fas fa-angle-down dropdown-toggle"></i></a>
                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <ul class="dropdown-menu" role="menu">
                                    <li class="dropdown"><a href="{{ route('gallery') }}">Images</a></li>
                                    <li class="dropdown"><a href="{{ route('videos') }}">General Videos</a></li>
                                    <li class="dropdown"><a href="{{ route('installationvideos') }}">Product installation Videos</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('brochure') }}" class="nav-link">Downloads</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('blog') }}" class="nav-link">Blog</a>
                            </li>

                            <!-- <li class="nav-item">
                                <a href="{{ url('catalog') }}" class="nav-link">Shop</a>
                            </li> -->

                            <li class="nav-item dropdown simple-dropdown">
                                <a href="{{ url('catalog') }}" class="nav-link" data-toggle="dropdown">Shop <i
                                        class="fas fa-angle-down dropdown-toggle"></i></a>
                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <ul class="dropdown-menu" role="menu">
                                    <li class="dropdown"><a href="{{ route('front.catalog') }}">{{__('Full Catalog')}}</a></li>
                                    @foreach (DB::table('categories')->whereStatus(1)->get() as $category)
                                    <li class="dropdown"><a href="{{ route('front.category', $category->slug) }}">{{$category->name}}</a></li>
                                    @endforeach
                                </ul>
                            </li>

                            <!-- <li class="nav-item dropdown megamenu">
                                <a href="#" class="nav-link">Shop <i class="fas fa-angle-down dropdown-toggle"></i></a>

                                <i class="fa fa-angle-down dropdown-toggle" data-toggle="dropdown"
                                    aria-hidden="true"></i>
                                <div class="menu-back-div dropdown-menu megamenu-content" role="menu">
                                    <div class="d-lg-flex justify-content-center">
                                        <ul class="d-lg-inline-block">
                                            <li><a href="#">Door Handle</a></li>
                                            <li><a href="#">Cabinet & Pull Handles</a></li>
                                            <li><a href="#">Mortise Lock</a></li>
                                            <li><a href="#">Cylinders & Pincylindrical Lock</a></li>
                                        </ul>
                                        <ul class="d-lg-inline-block">
                                            <li><a href="#">Main Door lock</a></li>
                                            <li><a href="#">Godwn & Shutter lock</a></li>
                                            <li><a href="#">Furniture Locks</a></li>
                                            <li><a href="#">Ball Bearing Slides</a></li>

                                        </ul>
                                        <ul class="d-lg-inline-block">
                                            <li><a href="#">Furniture Hardware</a></li>
                                            <li><a href="#">Furniture & Door Hardware</a></li>
                                            <li><a href="#">Door Bolt & Accessories</a></li>
                                            <li><a href="#">Padlocks</a></li>

                                        </ul>
                                        <ul class="d-lg-inline-block">
                                            <li><a href="#">Screws & Fasteners</a></li>
                                            <li><a href="#">Modular Kitchen</a></li>
                                            <li><a href="#">Modular Storage</a></li>
                                            <li><a href="#">Bike & Cycle Lock</a></li>

                                        </ul>
                                    </div>
                                </div>
                            </li> -->
                        </ul>
                    </div>
                </div>
                {{--

                <div class="col-auto col-md-2 text-right hidden-xs px-lg-0 hide-social-icon">
                    <div class="header-social-icon d-inline-block">
                        <a href="https://www.facebook.com/HarrisonLocks-1494725410855716" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="javascript:void(0)" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="javascript:void(0)" target="_blank"><i class="fab fa-twitter"></i></a>

                        <a href="{{ route('user.login') }}"><i class="fa fa-user"></i></a>

                        <a href="{{route('front.cart')}}" class="dropdown-toggle">
                            <i class="fa fa-shopping-bag"></i>
                            <span class="count-label cart_count">{{Session::has('cart') ? count(Session::get('cart')) : '0'}} </span>

                            <div class="toolbar-dropdown cart-dropdown widget-cart  cart_view_header" id="header_cart_load" data-target="{{route('front.header.cart')}}">
                                @include('includes.header_cart')
                            </div>
                        </a>
                        <div class="header-search-icon search-form-wrapper">
                            <a href="javascript:void(0)" class="search-form-icon header-search-form"><i
                                    class="feather icon-feather-search"></i></a>
                            <!-- start search input -->
                            <div class="form-wrapper">
                                <button title="Close" type="button" class="search-close alt-font">×</button>
                                <form id="search-form" role="search" method="get" class="search-form text-left"
                                    action="#">
                                    <div class="search-form-box">
                                        <span
                                            class="search-label alt-font text-small text-uppercase text-medium-gray">What
                                            are you looking for?</span>
                                        <input class="search-input alt-font" id="search-form-input5e219ef164995"
                                            placeholder="Enter your keywords..." name="s" value="" type="text"
                                            autocomplete="off">
                                        <button type="submit" class="search-button">
                                            <i class="feather icon-feather-search" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <!-- end search input -->
                        </div>
                    </div>
                </div>
                --}}
                <div class="col-auto col-lg-1 text-right pr-0 font-size-0">
                    <div class="header-search-icon search-form-wrapper">
                        <a href="javascript:void(0)"  data-toggle="tooltip" data-original-title="{{__('Search')}}" class="search-form-icon header-search-form"><i class="feather icon-feather-search"></i></a>
                        <!-- start search input -->
                        <div class="form-wrapper">
                            <button title="Close" type="button" class="search-close alt-font">×</button>
                            <form id="search-form" role="search" method="get" class="search-form text-left" action="{{route('front.catalog')}}" id="header_search_form">
                                <div class="search-form-box">
                                    <span class="search-label alt-font text-small text-medium-gray">What are you looking for?</span>

                                 <div class="search_cont">
                                    <select name="type" name="type" class="search-select" id="search_type" data-target="{{route('front.search.suggest')}}">
                                        <option value="catalog" @if(isset($_GET['type']) && $_GET['type']=='catalog' ) selected @endif>Catalog</option>
                                        <option value="global" @if(isset($_GET['type']) && $_GET['type']=='global' ) selected @endif>Global</option>
                                    </select>
                                    <input class="search-input alt-font" data-target="{{route('front.search.suggest')}}" id="__product__search" name="search" placeholder="Enter your keywords..." autocomplete="on" value="{{ $_GET['search']??'' }}" autocomplete="off">
                                    <button type="submit" class="search-button">
                                        <i class="feather icon-feather-search" aria-hidden="true"></i>
                                    </button>
                                    <div class="serch-result d-none">
                                            <!-- search result  -->
                                    </div>
                                </div>
                                </div>
                            </form>
                        </div>
                        <!-- end search input -->
                    </div>
                    @if(Auth::check())
                    <div class="header-cart-icon">
                        <a href="{{route('user.wishlist.index')}}" data-toggle="tooltip" data-original-title="{{__('Wishlist')}}">
                            <i class="feather icon-feather-heart"></i>
                            <span class="cart-count alt-font bg-fast-blue text-white wishlist_count">{{Auth::user()->wishlists->count()}}</span>
                        </a>
                    </div>
                    @endif
                    <div class="header-language dropdown d-lg-inline-block">
                        @if(!Auth::user())
                        <a href="{{route('user.login')}}" data-toggle="tooltip" data-original-title="{{__('Sign-In / Sign-Up')}}"><i class="feather icon-feather-user"></i></a>
                        @else
                        <a href="javascript:void(0);" data-toggle="tooltip" data-original-title="{{__('Profile')}}"><i class="feather icon-feather-user"></i></a>
                        <ul class="dropdown-menu alt-font">
                            <li>
                                <a href="{{route('user.dashboard')}}" title="Dashboard">
                                    <span class="icon-country">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{route('user.logout')}}" title="Logout">
                                    <span class="icon-country">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </span>
                                    Logout
                                </a>
                            </li>
                        </ul>
                        @endif
                    </div>
                    <div class="header-cart-icon dropdown">
                        <a href="javascript:void(0);">
                            <i class="feather icon-feather-shopping-bag"></i>
                            <span class="cart-count alt-font bg-fast-blue text-white cart_count">{{Session::has('cart') ? count(Session::get('cart')) : '0'}}</span>
                        </a>
                        <ul class="dropdown-menu cart-item-list cart_view_header" id="header_cart_load" data-target="{{route('front.header.cart')}}">
                            @include('includes.header_cart')
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

    <!-- end navigation -->
</header>
<!-- end HARRISON header -->

@yield('content')

<button style="position: fixed; right: 10px; bottom: 20px;" class="btn btn-success" data-toggle="modal" data-target="#enquiryModal">
    Enquiry
</button>
<div class="modal fade" id="enquiryModal" tabindex="-1" role="dialog" aria-labelledby="enquiryModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="enquiryForm">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Enquiry</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" >
                <input type="text" name="mobile" class="form-control mb-2" placeholder="Mobile" required>
                <input type="text" name="city" class="form-control mb-2" placeholder="City" required>
                <input type="text" name="address" class="form-control mb-2" placeholder="Full Address" >
                <textarea name="message" class="form-control mb-2" placeholder="Message" rows="3" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Send</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </form>
  </div>
</div>


<!--    announcement banner section start   -->
<!-- <a class="announcement-banner" href="#announcement-modal"></a>
    <div id="announcement-modal" class="mfp-hide white-popup">
        @if ($setting->announcement_type == 'newletter')
            <div class="announcement-with-content">
                <div class="left-area">
                    <img src="{{ asset('assets/images/'.$setting->announcement) }}" alt="">
                </div>
                <div class="right-area">
                    <h3 class="">{{  $setting->announcement_title }}</h3>
                    <p>{{ $setting->announcement_details }}</p>
                    <form class="subscriber-form" action="{{route('front.subscriber.submit')}}" method="post">
                        @csrf
                        <div class="input-group">
                            <input class="form-control" type="email" name="email" placeholder="{{__('Your e-mail')}}">
                            <span class="input-group-addon"><i class="icon-mail"></i></span> </div>
                        <div aria-hidden="true">
                            <input type="hidden" name="b_c7103e2c981361a6639545bd5_1194bb7544" tabindex="-1">
                        </div>

                        <button class="btn btn-primary btn-block mt-2" type="submit">
                            <span>{{__('Subscribe')}}</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ $setting->announcement_link }}" target="_blank">
                <img src="{{ asset('assets/images/'.$setting->announcement) }}" alt="">
            </a>
            <button title="Close (Esc)" type="button" class="mfp-close">×</button>
        @endif
    </div> -->
<!--    announcement banner section end   -->

<!-- theme Site Footer-->
{{--
<footer class="site-footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-6">
          <!-- Contact Info-->
          <section class="widget widget-light-skin">
            <h3 class="widget-title">{{__('Get In Touch')}}</h3>
            <p class="mb-1"><strong>{{__('Address')}}: </strong> {{$setting->footer_address}}</p>
            <p class="mb-1"><strong>{{__('Phone')}}: </strong> {{$setting->footer_phone}}</p>
            <p class="mb-3"><strong>{{__('Email')}}: </strong> {{$setting->footer_email}}</p>
            <ul class="list-unstyled text-sm">
              <li><span class=""><strong>{{__('Monday-Friday')}}: </strong></span>{{$setting->friday_start}} - {{$setting->friday_end}}</li>
              <li><span class=""><strong>{{__('Saturday')}}: </strong></span>{{$setting->satureday_start}} - {{$setting->satureday_end}}</li>
            </ul>
            @php
                $links = json_decode($setting->social_link,true)['links'];
                $icons = json_decode($setting->social_link,true)['icons'];
            @endphp
            <div class="footer-social-links">
                @foreach ($links as $link_key => $link)
                <a href="{{$link}}"><span><i class="{{$icons[$link_key]}}"></i></span></a>
                @endforeach
            </div>
          </section>
        </div>
        <div class="col-lg-4 col-sm-6">
          <!-- Customer Info-->
          <div class="widget widget-links widget-light-skin">
            <h3 class="widget-title">{{__('Usefull Links')}}</h3>
            <ul>
                @if ($setting->is_faq == 1)
                <li>
                    <a class="" href="{{route('front.faq')}}">{{__('Faq')}}</a>
                </li>
                @endif
                @foreach (DB::table('pages')->wherePos(2)->orwhere('pos',1)->get() as $page)
                <li><a href="{{route('front.page',$page->slug)}}">{{$page->title}}</a></li>

                @endforeach

            </ul>
          </div>
        </div>
        <div class="col-lg-4">
            <!-- Subscription-->
            <section class="widget">
              <h3 class="widget-title">{{__('Newsletter')}}</h3>
              <form class="row subscriber-form" action="{{route('front.subscriber.submit')}}" method="post">
                @csrf
                <div class="col-sm-12">
                  <div class="input-group">
                    <input class="form-control" type="email" name="email" placeholder="{{__('Your e-mail')}}">
                    <span class="input-group-addon"><i class="icon-mail"></i></span> </div>
                  <div aria-hidden="true">
                    <input type="hidden" name="b_c7103e2c981361a6639545bd5_1194bb7544" tabindex="-1">
                  </div>

                </div>
                <div class="col-sm-12">
                  <button class="btn btn-primary btn-block mt-2" type="submit">
                      <span>{{__('Subscribe')}}</span>
                  </button>
                </div>
                <div class="col-lg-12">
                    <p class="text-sm opacity-80 pt-2">{{__('Subscribe to our Newsletter to receive early discount offers, latest news, sales and promo information.')}}</p>
                </div>
              </form>
              <div class="pt-3"><img class="d-block gateway_image" src="{{ $setting->footer_gateway_img ? asset('assets/images/'.$setting->footer_gateway_img) : asset('system/resources/assets/images/placeholder.png') }}"></div>
            </section>
          </div>
      </div>
      <!-- Copyright-->
      <p class="footer-copyright"> {{$setting->copy_right}}</p>
    </div>
</footer>


<!-- Back To Top Button-->
<a class="scroll-to-top-btn" href="#">
    <i class="icon-chevron-up"></i>
</a>
<!-- Backdrop-->
<div class="site-backdrop"></div>

--}}


<div class="compare-fixted fade {{ (Session::has('compare') && count(Session::get('compare')) > 0) ? 'show' : ''}}">
    <a href="{{ route('fornt.compare.index') }}" class="btn btn-sm btn-primary">
        <i class="fal fa-repeat"></i> Compare <span class="badge badge-danger compare_count">{{Session::has('compare') ? count(Session::get('compare')) : '0'}}</span>
    </a>
</div>

<!-- Harrison footer-->

<footer class="footer-dark bg-slate-blue bg7-g">
    <div class="footer-top padding-40px-tb border-bottom border-color-white-transparent">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-12 text-center sm-margin-20px-bottom">
                    <span
                        class="alt-font font-weight-500 d-inline-block align-middle margin-5px-right text-uppercase">FOR
                        SALES AND BUSINESS QUERY</span>
                    <a href="tel:1800-572-5795"
                        class="alt-font font-weight-500 text-large d-inline-block text-white text-uppercase text-decoration-line-bottom-gradient">1800-572-5795<span
                            class="bg-white"></span></a>
                </div>

            </div>
        </div>
    </div>
    <div class="footer-bottom ">
        <div class="container">
            <div class="row ">

                <!-- start footer column -->
                <div class="col-12 col-xl-4 col-lg col-sm-6 md-margin-50px-bottom xs-margin-25px-bottom">
                    <a href="{{ url('/') }}"><img src="{{ asset('assets/harrison/images/logo.png') }}" alt="Footer Logo"></a>
                    <p style="padding-top:15px;">Harrison has been known for providing the best security & hardware solutions. We're celebrating 65+ years of setting the standards of excellence and pushing the limits of product design.</p>
                </div>
                <!-- end footer column -->

                <!-- start footer column -->
                <div class="col-12 col-xl-2 col-lg col-sm-6 md-margin-50px-bottom xs-margin-25px-bottom">
                    <h4>Quick Link</h4>
                    <ul>
                        <!-- <li><a href="#">Products</a></li> -->
                        <li><a href="{{ route('corporateOverview') }}">About Us</a></li>
                        <li><a href="{{ route('front.contact') }}">Contact us</a></li>
                        <li><a href="{{ url('blog') }}">Blog</a></li>
                        <li><a href="{{ route('form.career') }}">Career</a></li>
                        <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('disclaimer') }}">Disclaimer</a></li>
                        <li><a href="{{ url('terms-and-conditions') }}">Terms & Conditions</a></li>
                    </ul>
                </div>
                <!-- end footer column -->

                <!-- start footer column -->
                <div
                    class="col-12 col-xl-3 col-lg col-sm-6 md-margin-50px-bottom xs-margin-25px-bottom contact-info">
                    <h4>Contact Info</h4>
                    <ul class="address-infor">
                        <li>
                            <div class="desc">13 & 14, Central Market, Punjabi Bagh (West), New Delhi-110026
                            </div>
                        </li>
                        <li>
                            <div class="desc">
                                <a href="tel:1145761101">+91 114 576 1101 -10 ( 10 lines)</a>
                            </div>
                        </li>
                        <li>
                            <div class="desc">
                                <a href="mailto:info@harrisonlocks.com">info@harrisonlocks.com</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- end footer column -->

                <!-- start footer column -->
                <div
                    class="col-12 col-xl-3 col-lg-4 col-sm-6 text-sm-center text-lg-left last-paragraph-no-margin">
                    <h4>Subscribe to newsletter</h4>
                    <form class="row subscriber-form" action="{{route('front.subscriber.submit')}}" method="post">
                        @csrf
                        <div class="newsletter-style-03 position-relative margin-30px-tb">
                            <input class="small-input border-transperent rounded m-0 required" name="email"
                                placeholder="Enter your email address" type="email">
                            <button class="btn btn-gradient-fast-blue-purple rounded-right" type="submit">
                                <i class="feather icon-feather-mail icon-extra-small m-0"></i></button>
                            <div class="form-results rounded position-absolute d-none"></div>
                        </div>
                    </form>
                    @php
                        $links = json_decode($setting->social_link,true)['links'];
                        $icons = json_decode($setting->social_link,true)['icons'];
                    @endphp
                    <div class="footer-social-links">
                        @foreach ($links as $link_key => $link)
                            @if(!empty($link))
                                <a href="{{$link}}" target="_blank"><span><i class="{{$icons[$link_key]}}"></i></span></a>
                            @endif
                        @endforeach
                    </div>
                </div>
                <!-- end footer column -->
            </div>
        </div>
    </div>
    <div class="copyright">
        <p>Copyright &copy; 2022 www.harrisonlocks.com | All rights reserved.</p>
    </div>
</footer>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="feather icon-feather-arrow-up"></i></a>

<!-- Harrison footer end -->



<!-- home page popup -->

@if(checkAnnouncement($setting))
<!-- Modal -->
<div class="modal fade" id="homePopup" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
            <i class="line-icon-Close"></i>
        </button>

      </div>
      <div class="modal-body">
        @if(!empty($setting->announcement_yt_link))
            <iframe width="100%" height="100%" src="{{ $setting->announcement_yt_link }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        @elseif(!empty($setting->announcement))
            @if($setting->announcement_link) <a href="{{ $setting->announcement_link }}"> @endif
            <img src="{{ asset('assets/images/'.$setting->announcement) }}">
            @if($setting->announcement_link) </a> @endif
        @endif
        <!--  -->
      </div>

    </div>
  </div>
</div>
@endif

@php $countries = OrderHelper::getAllCountries(); @endphp
<!-- Product inquiry Modal -->
<div class="modal fade" id="product_inquiry" tabindex="-1" role="dialog" aria-labelledby="product_inquiryCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <form action="#" class="product_inquiry_form">
            <div class="modal-header">
                <p class="modal-title" id="product_inquiry_title">Inquiry Now</p>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                @csrf
                <div class="row">
                    <div class="col">
                        <input type="text" name="name" class="form-control" placeholder="Full name" required>
                    </div>
                    <div class="col">
                        <input type="text" name="phone" class="form-control" placeholder="Phone" required>
                    </div>
                    <div class="col-12">
                        <input type="email" name="email" class="form-control" placeholder="E-mail Address" required>
                    </div>
                    <div class="col-12">
                        <textarea name="address" class="form-control" rows="2" placeholder="Address"></textarea>
                    </div>
                    <div class="col">
                        <select name="country" id="country" class="form-control">
                            <option value="">Country *</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->name }}" action="{{ route('front.allStates', $country->id) }}"> {{ $country->name }} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <div id="state_group">
                            <select class="form-control" name="state" id="state" required>
                                <option value="">State *</option>
                            </select>
                        </div>
                    </div>
                    <div class="col">
                        <div id="city_group">
                            <select class="form-control" name="city" id="city" required>
                                <option value="">City *</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <textarea name="message" class="form-control" rows="5" placeholder="Message"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-gradient-light-purple-light-orange btn-block">
                    <i class="fa fa-spinner fa-spin d-none"></i> Submit
                </button>
            </div>
        </form>
    </div>
  </div>
</div>

<!-- Cookie alert dialog  -->
@if ($setting->is_cookie == 1)
@include('cookieConsent::index')
@endif

<!-- Cookie alert dialog  -->


@php
    $mainbs = [];
    $mainbs['is_announcement'] = $setting->is_announcement;
    $mainbs['announcement_delay'] = $setting->announcement_delay;
    $mainbs['overlay'] = $setting->overlay;
    $mainbs = json_encode($mainbs);
@endphp

<script>
    var mainbs = {!! $mainbs !!};
    var decimal_separator = '{!! $setting->decimal_separator !!}';
    var thousand_separator = '{!! $setting->thousand_separator !!}';
</script>

<!-- JavaScript (jQuery) libraries, plugins and custom scripts-->
<!-- <script type="text/javascript" src="{{asset('assets/front/js/plugins.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/back/js/plugin/bootstrap-notify/bootstrap-notify.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/scripts.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/lazy.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/lazy.plugin.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/myscript.js')}}"></script> -->


<!-- Harrison script -->
<script type="text/javascript" src="{{asset('assets/front/harrison/js/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{asset('assets/front/harrison/js/theme-vendors.min.js') }}"></script>
<script type="text/javascript" src="{{asset('assets/front/harrison/js/main.js') }}"></script>
<!-- End harrison script -->

<script type="text/javascript" src="{{asset('assets/front/js/plugins.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/back/js/plugin/bootstrap-notify/bootstrap-notify.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/lazy.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/lazy.plugin.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/scripts.min.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/front/js/myscript.js?v=3')}}"></script>
<script>
    $('#enquiryForm').on('submit', function(e){
        e.preventDefault();
        $.ajax({
            url: "{{ route('enquiry.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(response){
                alert(response.message);
                $('#enquiryForm')[0].reset();
                location.reload();
                $('#enquiryModal').modal('hide');
            },
            error: function(xhr){
                alert("Please fill in all fields correctly.");
            }
        });
    });

</script>
<script>
    window.addEventListener("scroll", function () {
        var navbar = document.getElementById("mainNavbar");
        if (window.scrollY > 100) {
            navbar.classList.add("fixed-top");
        } else {
            navbar.classList.remove("fixed-top");
        }
    });
</script>

@yield('script')

@stack('scripts')

@if($setting->is_facebook_messenger	== '1')
 {!!  $setting->facebook_messenger !!}
@endif

<script type="text/javascript">
    let mainurl = '{{route('front.index')}}';

    let view_extra_index = 0;
      // Notifications
      function SuccessNotification(title){
            $.notify({
                title: ` <strong>${title}</strong>`,
                message: '',
                icon: 'fas fa-check-circle'
                },{
                element: 'body',
                position: null,
                type: "success",
                allow_dismiss: true,
                newest_on_top: false,
                showProgressbar: false,
                placement: {
                    from: "top",
                    align: "center"
                },
                offset: 20,
                spacing: 10,
                z_index: 1031,
                delay: 5000,
                timer: 1000,
                url_target: '_blank',
                mouse_over: null,
                animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                },
                onShow: null,
                onShown: null,
                onClose: null,
                onClosed: null,
                icon_type: 'class'
            });
        }

        function DangerNotification(title){
            $.notify({
                // options
                title: ` <strong>${title}</strong>`,
                message: '',
                icon: 'fas fa-exclamation-triangle'
                },{
                // settings
                element: 'body',
                position: null,
                type: "danger",
                allow_dismiss: true,
                newest_on_top: false,
                showProgressbar: false,
                placement: {
                    from: "top",
                    align: "center"
                },
                offset: 20,
                spacing: 10,
                z_index: 1031,
                delay: 5000,
                timer: 1000,
                url_target: '_blank',
                mouse_over: null,
                animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                },
                onShow: null,
                onShown: null,
                onClose: null,
                onClosed: null,
                icon_type: 'class'
            });
        }
        // Notifications Ends
    </script>

    @if(Session::has('error'))
    <script>
      $(document).ready(function(){
        DangerNotification('{{Session::get('error')}}')
      })

    </script>
    @endif
    @if(Session::has('success'))
    <script>
      $(document).ready(function(){
        SuccessNotification('{{Session::get('success')}}');
      })

    </script>
    @endif


    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <!-- nice selector -->
    <script type="text/javascript" src="{{asset('assets/front/harrison/js/jquery.nice-select.min.js') }}"></script>
    <script>
        $(document).ready(function() {
          $('.search-select').niceSelect();
        });
    </script>
    <!-- Initialize Swiper -->
    <script>
        function initSwiper() {
            var swiper = new Swiper(".listCatalog", {
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                 },
                spaceBetween: 30,
                loop:true,
                autoplay: {
                    enabled: false,
                    delay: 1,
                },
                speed: 1000,
                disableOnInteraction: true,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },

            });
        }



        $(document).on('mouseenter', '.listCatalog', function(){
            (this).swiper.autoplay.start();
        });
        $(document).on('mouseleave', '.listCatalog', function(){
            (this).swiper.autoplay.stop();
        });

        jQuery(document).ready(function() {
            initSwiper();

            $(document).on('click', '.product_inquiry_btn', function(){
                var btn = $(this);
                $('#product_inquiry').modal('show');
                $('#product_inquiry_title').text(btn.attr('ptitle'));
                $('.product_inquiry_form').attr('action', btn.attr('action'));
            })
        });

    </script>

@if(checkAnnouncement($setting))
<script>
        $(window).on('load', function() {

            if(getCookie('harrisonPopState') === null) {

                setCookie('harrisonPopState', 'seen', (10*60*1000));

                setTimeout(function() {
                    $('#homePopup').modal('show');
                }, '{{ $setting->announcement_delay*1000 }}');
            }

        });

        function setCookie( c_name, value, exdays ) {
            var c_value = escape(value);
            if (exdays) {
                var exdate = new Date();
                exdate.setTime( exdate.getTime() + exdays );
                c_value += '; expires=' + exdate.toUTCString();
            }
            document.cookie = c_name + '=' + c_value;
        }

        function getCookie( c_name ) {
            var i, x, y, cookies = document.cookie.split( ';' );

            for ( i = 0; i < cookies.length; i++ ) {
                x = cookies[i].substr( 0, cookies[i].indexOf( '=') );
                y = cookies[i].substr( cookies[i].indexOf( '=') + 1 );
                x = x.replace( /^\s+|\s+$/g, '' );

                if ( x === c_name ) {
                    return unescape( y );
                }
            }

            return null;
        }
    </script>
@endif

</body>
</html>