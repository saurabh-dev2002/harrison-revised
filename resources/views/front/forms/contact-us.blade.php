@extends('master.front')
@section('meta')
<meta name="keywords" content="{{$setting->meta_keywords}}">
<meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
{{__('Contact')}}
@endsection

@section('content')
<!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Contact Us'])

@include('includes.alert')

<!-- Page Content-->
<section class="cover-background big-section xs-no-padding-tb xs-border-tb border-color-medium-gray wow animate__fadeIn"
    style="background-image: url(&quot;{{ asset('assets/harrison/images/home-finance-service-bg.jpg') }}&quot;); visibility: visible; animation-name: fadeIn;">
    <div class="container xs-no-padding-lr mt-50">
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                <div
                    class="bg-white contact_bg box-shadow-large border-radius-6px padding-3-rem-tb padding-3-rem-lr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">

                    <h5
                        class="text-center alt-font text-dark-charcoal font-weight-700 text-uppercase letter-spacing-minus-1px margin-40px-bottom w-80 mx-auto xs-w-100">Enquiry</h5>
                    
                <form id="project-contact-form" class="needs-validation" method="Post"
                    action="{{route('front.contact.submit')}}" novalidate>
                    @csrf
                    <div class="row">
                        <div class="col sm-margin-0px-bottom">
                           <!-- <label>Your Name<span>*</span></label> -->
                            <input class="form-control margin-0px-bottom" name="name" type="text" id="name"  placeholder="{{__('Your Name *')}}"  value="{{ old('name') }}" required onkeypress="StringOnly(event)">
                            @error('name')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                           
                            <!-- <label>Your E-mail<span>*</span></label> -->
                            <input class="form-control margin-12px-bottom" type="email" name="email" placeholder="{{__('Your E-mail address *')}}" id="contact-email" value="{{ old('email') }}" required>
                            @error('email')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                            
                            <!-- <label>Your Mobile<span>*</span></label> -->
                            <input class="form-control margin-12px-bottom" type="text" minlength="10" maxlength="10" name="phone" id="contact-tel" placeholder="{{__('Your Mobile *')}}" value="{{ old('phone') }}" required onkeypress="NumbersOnly(event)">
                            @error('phone')
                            <p class="text-danger">{{$message}}</p>
                            @enderror

                            <select class="form-control margin-12px-bottom" name="country" id="country" required>
                                <option value="">Country *</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->name }}" action="{{ route('front.allStates', $country->id) }}"> {{ $country->name }} </option>
                                @endforeach
                            </select>
                                        
                            @error('country')
                            <span class="text-danger">{{$message}}</span>
                            @enderror

                            <div id="state_group">
                                <select class="form-control margin-12px-bottom" name="state" id="state" required>
                                    <option value="">State *</option>
                                </select>
                                @error('state')
                                    <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>

                            <div id="city_group">
                                <select class="form-control margin-12px-bottom" name="city" id="city" required>
                                    <option value="">City *</option>
                                </select>
                                @error('city')
                                    <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>

                            <!-- <label>Write your message here...</label> -->
                            <textarea class="form-control medium-textarea" rows="3" name="message" placeholder="{{__('Write your message here...')}}"></textarea>
                            @error('message')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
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

                        <div class="text-left margin-30px-bottom">
                            <input type="checkbox" name="terms_condition" id="terms_condition" value="1"
                                class="terms-condition d-inline-block align-top w-auto mb-0 margin-10px-right margin-5px-top required"
                                required>
                            <label for="terms_condition"
                                class="text-small d-inline-block align-top w-85 md-w-90 xs-w-85">I accept the terms
                                &amp; conditions and I understand that my data will be hold securely in accordance with
                                the <a href="{{ url('privacy-policy') }}" target="_blank"
                                    class="text-decoration-underline text-extra-dark-gray">privacy policy</a>.</label>
                        </div>
                        <div class="text-center">
                            <input type="hidden" name="redirect" value="">
                            <button id="project-contact-us-button"
                                class="btn btn-medium btn-fancy btn-gradient-sky-blue-pink mb-0" type="submit">Submit Details</button>
                        </div>
                    </div>
                </form>
              </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                <div class="text-center contact_bg bg-white box-shadow-large border-radius-6px padding-3-rem-tb padding-3-rem-lr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">

                    <h5 class="alt-font text-dark-charcoal font-weight-700 text-uppercase letter-spacing-minus-1px margin-40px-bottom w-80 mx-auto xs-w-100">CONTACT INFO</h5>

                    <!-- start contact form -->
                    <div class="contact_detail">
                        <ul class="icon-list">
                            <li><i class="fab ti-location-pin"></i>13 & 14, Central Market, Punjabi Bagh (West), <br>New Delhi - 110026</li>
                            <li><i class="fab line-icon-Phone-2"></i>+91 114 576 1101 - 10 (10 lines)</li>
                            <li><i class="fab line-icon-Email"></i><a
                                    href="mailto:info@harrisonlocks.com">info@harrisonlocks.com</a></li>
                        </ul>
                    </div>

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3500.6213687680392!2d77.13164751508346!3d28.671053682402665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d03a4e5c1bd4d%3A0x4e54092bb285b3e1!2sHarrison%20Locks!5e0!3m2!1sen!2sin!4v1655368891384!5m2!1sen!2sin"
                        width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>



            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="text-center mt50 bg-white box-shadow-large border-radius-6px padding-3-rem-tb padding-3-rem-lr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">
                    <img src="{{ asset('assets/harrison/images/location-map.jpg')}}" >
                </div>
            </div>


        </div>
    </div>
</section>

<!--section class="big-section cont_enquery wow animate__fadeIn"
    style="visibility: visible; animation-name: fadeIn; margin-bottom:25px">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center mt-30 mb-30">
                <h6 class="alt-font text-extra-dark-gray font-weight-500">Enquiry</h6>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <form id="project-contact-form" class="needs-validation" method="Post"
                    action="{{route('front.contact.submit')}}" novalidate>
                    @csrf
                    <div class="row row-cols-1 row-cols-md-2">
                        <div class="col margin-2-rem-bottom sm-margin-0px-bottom">
                            <input class="form-control margin-0px-bottom" name="name" type="text" id="name"
                                placeholder="{{__('Your Name *')}}" value="{{ old('name') }}" required>
                            @error('name')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                            <input class="form-control margin-25px-bottom" type="email" name="email" id="contact-email"
                                placeholder="{{__('Your E-mail address *')}}" value="{{ old('email') }}" required>
                            @error('email')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                            <input class="form-control mb-0" type="text" name="phone" id="contact-tel"
                                placeholder="{{__('Your Mobile *')}}" value="{{ old('phone') }}" required>
                            @error('phone')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="col margin-2-rem-bottom sm-margin-10px-bottom">
                            <textarea class="form-control medium-textarea bg-white h-200px" rows="7" name="comment"
                                placeholder="{{__('Write your message here...')}}">{{ old('message') }}</textarea>
                            @error('message')
                            <p class="text-danger">{{$message}}</p>
                            @enderror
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

                        <div class="col text-left sm-margin-20px-bottom">
                            <input type="checkbox" name="terms_condition" id="terms_condition" value="1"
                                class="terms-condition d-inline-block align-top w-auto mb-0 margin-10px-right margin-5px-top required"
                                required>
                            <label for="terms_condition"
                                class="text-small d-inline-block align-top w-85 md-w-90 xs-w-85">I accept the terms
                                &amp; conditions and I understand that my data will be hold securely in accordance with
                                the <a href="privacy.html" target="_blank"
                                    class="text-decoration-underline text-extra-dark-gray">privacy policy</a>.</label>
                        </div>
                        <div class="col text-center text-md-right">
                            <input type="hidden" name="redirect" value="">
                            <button id="project-contact-us-button"
                                class="btn btn-medium btn-fancy btn-gradient-sky-blue-pink mb-0" type="submit">Send
                                Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section-->

<section class="big-section" style="background:#f7f7f7; padding:50px 0">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center margin-two-bottom">
                <h6 class="alt-font text-extra-dark-gray font-weight-500">Our Clients</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="logos">
                    <ul>
                        <li><img src="{{ asset('assets/harrison/images/clients/delhi-metro-rail-corporation-logo.jpg') }}"
                                data-no-retina=""></li>
                        <li><img src="{{ asset('assets/harrison/images/clients/nbcc-logo.jpg') }}" data-no-retina="">
                        </li>
                        <li><img src="{{ asset('assets/harrison/images/clients/dlf.jpg') }}" data-no-retina=""></li>
                        <li><img src="{{ asset('assets/harrison/images/clients/aace.jpg') }}" data-no-retina=""></li>
                        <li><img src="{{ asset('assets/harrison/images/clients/harvest-gold.jpg') }}" data-no-retina="">
                        </li>
                        <li><img src="{{ asset('assets/harrison/images/clients/fci.jpg') }}" data-no-retina=""></li>
                        <li><img src="{{ asset('assets/harrison/images/clients/hyper-city.jpg') }}" data-no-retina="">
                        </li>
                        <li><img src="{{ asset('assets/harrison/images/clients/tdi-creating.jpg') }}" data-no-retina="">
                        </li>
                        <li><img src="{{ asset('assets/harrison/images/clients/gaurs.jpg') }}" data-no-retina=""></li>
                        <li><img src="{{ asset('assets/harrison/images/clients/walmart.jpg') }}" data-no-retina=""></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-12 text-center">
                <a href="{{ url('our-client') }}" class="btn btn-small btn-dark-gray uppercase mt50">View All</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.apply-now-click').click(function() {
                var designation = $(this).attr('data-designation');
                $('#designation').val(designation);
            })
        });
    </script>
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

        function NumbersOnly(event) {
            var charCode = event.which ? event.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                event.preventDefault();
            }
        }

        function StringOnly(event) {
            var charCode = event.which ? event.which : event.keyCode;
            if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122)) {
                event.preventDefault();
            }
        }
    </script>
@endpush