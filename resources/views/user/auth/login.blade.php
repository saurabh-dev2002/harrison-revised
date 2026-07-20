@extends('master.front')
@section('title')
{{__('Login')}}
@endsection
@section('content')

<!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Login/Register'])
<!-- Page Content-->
<div class="container padding-bottom-3x padding-top-3x">

    <div class="row">
        <div class="col-md-6">
            <div
                class="login_block border-radius-6px padding-3-rem-tb padding-3-rem-lrr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">
                <form class="" method="post" action="{{route('user.login.submit')}}">
                    @csrf
                    <div class="card-body ">
                        <h4 class="margin-bottom-1x text-center">{{__('Login')}}</h4>

                        <div class="form-group input-group">
                            <input class="form-control" type="email" name="login_email" placeholder="{{ __('Email *') }}"
                                value="{{old('login_email')}}"><!--span class="input-group-addon"><i
                                    class="icon-mail"></i></span-->
                        </div>
                        @error('login_email')
                        <p class="text-danger">{{$message}}</p>
                        @enderror

                        <div class="form-group input-group">
                            <input class="form-control" type="password" name="login_password"
                                placeholder="{{ __('Password *') }}"><!--span class="input-group-addon"><i
                                    class="fa fa-key"></i></span-->
                        </div>
                        @error('login_password')
                        <p class="text-danger">{{$message}}</p>
                        @enderror

                        <div class="d-flex flex-wrap justify-content-between padding-bottom-1x">
                            <div class="custom-control custom-checkbox" style="padding-left:0px">
                                <input class="" type="checkbox" id="remember_me">
                                <label class="custom-control-label" for="remember_me">{{__('Remember me')}}</label>
                            </div><a class="navi-link" href="{{route('user.forgot')}}">{{__('Forgot password?')}}</a>
                        </div>
                        <div class="text-center">
                            <button
                                class="btn btn-medium btn-fancy btn-gradient-sky-blue-pink mb-0"
                                type="submit"><span>{{ __('Login') }}</span></button>
                        </div>
                        <!-- <div class="row">
                            <div class="col-lg-12 text-center mt-3">
                                @if($setting->facebook_check == 1)
                                <a class="facebook-btn mr-2"
                                    href="{{route('social.provider','facebook')}}">{{ __('Facebook login') }}
                                </a>
                                @endif
                                @if($setting->google_check == 1)
                                <a class="google-btn" href="{{route('social.provider','google')}}">
                                    {{ __('Google login') }}
                                </a>
                                @endif
                            </div>
                        </div> -->
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-6">
             
                <div class="register-area border-radius-6px padding-3-rem-tb padding-3-rem-lrr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">
                    <div class="card-body ">
                        <h4 class="margin-bottom-1x text-center">{{__('Register')}}</h4>
                        <form class="row" action="{{route('user.register.submit')}}" method="POST">
                            @csrf
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <!-- <label for="reg-fn">{{__('First Name')}} <span class="text-danger">*</span> </label> -->
                                    <input class="form-control" type="text" name="first_name"
                                        placeholder="{{__('First Name *')}}" id="reg-fn" value="{{old('first_name')}}"
                                        required>
                                    @error('first_name')
                                    <p class="text-danger">{{$message}}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <!-- <label for="reg-ln">{{__('Last Name')}}</label> -->
                                    <input class="form-control" type="text" name="last_name"
                                        placeholder="{{__('Last Name *')}}" id="reg-ln" value="{{old('last_name')}}">
                                    @error('last_name')
                                    <p class="text-danger">{{$message}}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <!-- <label for="reg-email">{{__('E-mail Address')}} <span
                                            class="text-danger">*</span></label> -->
                                    <input class="form-control" type="email" name="email"
                                        placeholder="{{__('E-mail Address *')}}" id="reg-email" value="{{old('email')}}"
                                        required>
                                    @error('email')
                                    <p class="text-danger">{{$message}}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <!-- <label for="reg-phone">{{__('Phone Number')}} <span
                                            class="text-danger">*</span></label> -->
                                    <input class="form-control" name="phone" type="text"
                                        placeholder="{{__('Phone Number *')}}" onkeypress="return phoneNumber(this)"
                                        minlength="5" maxlength="15" id="reg-phone" value="{{old('phone')}}" required>
                                    @error('phone')
                                    <p class="text-danger">{{$message}}</p>
                                    @endif
                                </div>
                            </div>

                            <script>
                              function phoneNumber(e) {
                                  var keyCode = e.keyCode || e.which;
                                  e.value = e.value.replace(/[^\d]/g, '');
                                  return true;
                                }
                            </script>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <!-- <label for="reg-pass">{{__('Password')}} <span class="text-danger">*</span></label> -->
                                    <input class="form-control" type="password" name="password"
                                        placeholder="{{__('Password *')}}" id="reg-pass" required>
                                    @error('password')
                                    <p class="text-danger">{{$message}}</p>
                                    @endif
                                </div>

                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <!-- <label for="reg-pass-confirm">{{__('Confirm Password')}} <span
                                            class="text-danger">*</span></label> -->
                                    <input class="form-control" type="password" name="password_confirmation"
                                        placeholder="{{__('Confirm Password *')}}" id="reg-pass-confirm" required>
                                </div>
                            </div>

                            @if ($setting->recaptcha == 1)
                            <div class="col-lg-12 mb-4">
                                {!! NoCaptcha::renderJs() !!}
                                {!! NoCaptcha::display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                @php
                                $errmsg = $errors->first('g-recaptcha-response');
                                @endphp
                                <p class="text-danger mb-0">{{__("$errmsg")}}</p>
                                @endif
                            </div>
                            @endif

                            <div class="col-12 text-center">
                                <button
                                    class="btn btn-medium btn-fancy btn-gradient-sky-blue-pink mb-0"
                                    type="submit"><span>{{__('Register')}}</span></button>
                            </div>
                        </form>
                    </div>
                </div>
             
        </div>
    </div>
</div>
<!-- Site Footer-->
@endsection