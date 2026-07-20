@extends('master.front')
@section('title')
    {{__('Dashboard')}}
@endsection
@section('content')

<!-- Page Title-->
  @include('includes.title', ['banner' => '', 'title'=>'Dashboard'])
  <!-- Page Content-->
  <div class="container padding-bottom-3x mb-1 mt-5">
  <div class="row">
         @include('includes.user_sitebar')
          <div class="col-lg-8 dashboard_page">
            <div class="padding-top-2x mt-2 hidden-lg-up"></div>
                <div class="row u-d-d">
                    <div class="col-md-4 mb-4">
                        <div class="card round">
                            <div class="card-body text-center">
                                <!-- <i class="icon-shopping-bag"></i> -->
                                <p class="mt-3">{{__('All Order')}}</p>
                                <h4><b>{{$allorders}}</b></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card round">
                            <div class="card-body text-center">
                                <!-- <i class="icon-shopping-bag"></i> -->
                                <p class="mt-3">{{__('Completed Order')}}</p>
                                <h4><b>{{$delivered}}</b></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card round">
                            <div class="card-body text-center">
                                <!-- <i class="icon-shopping-bag"></i> -->
                                <p class="mt-3">{{__('Processing Order')}}</p>
                                <h4><b>{{$progress}}</b></h4>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4 mb-4">
                        <div class="card round">
                            <div class="card-body text-center">
                                <!-- <i class="icon-shopping-bag"></i> -->
                                <p class="mt-3">{{__('Canceled Order')}}</p>
                                <h4><b>{{$canceled}}</b></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card round">
                            <div class="card-body text-center">
                                <!-- <i class="icon-shopping-bag"></i> -->
                                <p class="mt-3">{{__('Pending Order')}}</p>
                                <h4><b>{{$pending}}</b></h4>
                            </div>
                        </div>
                    </div>
                </div>
          </div>
        </div>
  </div>
@endsection
