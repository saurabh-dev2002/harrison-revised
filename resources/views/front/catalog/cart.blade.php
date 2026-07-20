@extends('master.front')
@section('title')
    {{__('Cart')}}
@endsection
@section('meta')
<meta name="keywords" content="{{$setting->meta_keywords}}">
<meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('content')
    <!-- Page Title-->
  @include('includes.title', ['banner' => '', 'title'=>'Cart'])

  @if(Session::has('cart') && count(Session::get('cart')) > 0)
  <div class="container padding-bottom-3x mb-1 mt-2">

      <!-- Shopping Cart-->
      <!-- <div id="view_cart_load">
      </div> -->
      <!-- start section -->
      <div class="wow animate__fadeIn" id="view_cart_load">
          @include('includes.cart')
      </div>
        <!-- end section -->
  </div>
  @else
  <div class="container padding-bottom-3x mb-1">
    <div class="card text-center">
      <div class="card-body padding-top-2x">
        <h3 class="card-title">{{__('Your shopping cart is empty.')}}</h3>
        <a class="btn btn-large btn-gradient-peacock-blue-crome-yellow d-table d-lg-inline-block lg-margin-15px-bottom md-margin-auto-lr" href="{{route('front.catalog')}}"><i class="icon-package pr-2"></i>{{__('View our products')}}</a></div>
      </div>
    </div>
  @endif
  <!-- Page Content-->


@endsection

