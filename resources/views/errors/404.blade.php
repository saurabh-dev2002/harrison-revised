@extends('master.front')
@section('meta')
<meta name="keywords" content="{{$setting->meta_keywords}}">
<meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
  {{ __('404 | Not Found') }}
@endsection

@section('content')
    <!-- Page Title-->
  @include('includes.title', ['banner' => '', 'title'=>'404 | Not Found'])
  <!-- Page Content-->
  <div class="container padding-bottom-3x mb-1 contact-page">


    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 order-lg-2 order-md-1 order-sm-1">
      <section class="bg-light-gray career">
        <div class="container">
            <div class="row justify-content-center wow animate__fadeIn">
                <div
                    class="col-12 col-lg-8 col-sm-10 text-center margin-5-rem-bottom md-margin-3-rem-bottom xs-margin-5-rem-bottom">
                    <h5 class="alt-font font-weight-600 text-extra-dark-gray d-inline-block">404 | Not Found</h5>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-lg-12">
                    <div class="panel-group accordion-event accordion-style-03" id="accordion3"
                        data-active-icon="fa-angle-down" data-inactive-icon="fa-angle-right">
                        <!-- start accordion item -->
                        <div class="panel bg-white box-shadow-small border-radius-5px wow animate__fadeIn"
                            data-wow-delay="0.2s">
                            <div class="panel-heading  active-accordion">
                                <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion3"
                                    href="#accordion" aria-expanded="false">
                                    <div class="panel-title">
                                        <span
                                            class="alt-font text-extra-dark-gray d-inline-block font-weight-500 fnt-20 d-align-center">
                                            {{ __('The resource request could not be found on this server !') }}
                                        </span><br><br>
                                        <a class="btn btn-info js-cookie-consent-agree cookie-consent__agree" href="{{ route('front.index') }}">{{ __('Back Home') }}</a>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <!-- end accordion item -->
                    </div>
                </div>
            </div>
          </div>
      </section>
      </div>
    </div>
  </div>
@endsection