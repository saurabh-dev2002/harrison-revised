@extends('master.front')
@section('meta')
<meta name="keywords" content="{{$setting->meta_keywords}}">
<meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
{{__('Career with Harrison')}}
@endsection

@section('content')
<!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Career with us'])

@include('includes.alert')

<!-- Page Content-->
<section class="bg-light-gray career">
    <div class="container">
        <div class="row justify-content-center wow animate__fadeIn">
            <div
                class="col-12 col-lg-8 col-sm-10 text-center margin-5-rem-bottom md-margin-3-rem-bottom xs-margin-5-rem-bottom">
                <h5 class="alt-font font-weight-600 text-extra-dark-gray d-inline-block">Current Opening(s)</h5>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-12">
                <div class="panel-group accordion-event accordion-style-03" id="accordion3"
                    data-active-icon="fa-angle-down" data-inactive-icon="fa-angle-right">
                    <!-- start accordion item -->
                    @php $i = 1; @endphp
                    @foreach($openings as $opening)
                    <div class="panel bg-white box-shadow-small border-radius-5px wow animate__fadeIn"
                        data-wow-delay="0.2s">
                        <div class="panel-heading @if($i == 1) active-accordion @endif">
                            <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion3"
                                href="#accordion-{{ $opening->id }}" aria-expanded="false">
                                <div class="panel-title">
                                    <span
                                        class="alt-font text-extra-dark-gray d-inline-block font-weight-500 fnt-20">
                                        {{ $opening->title }}
                                    </span>
                                    <i class="indicator fas fa-angle-down text-extra-dark-gray icon-extra-small"></i>
                                </div>
                            </a>
                        </div>
                        <div id="accordion-{{ $opening->id }}" class="panel-collapse collapse @if($i == 1) show @endif" data-parent="#accordion3">
                            <div class="panel-body">
                                <b>Key Responsibilities</b>
                                <ul class="list-style-02 mt15 ">
                                    @php $skills = json_decode($opening->skills, true); @endphp
                                    @foreach($skills as $skill)
                                    <li class="margin-20px-bottom">
                                        <i class="feather icon-feather-arrow-right-circle text-large text-fast-blue position-relative margin-10px-right"
                                            aria-hidden="true"></i>
                                        {{ $skill }}
                                    </li>
                                    @endforeach
                                </ul>

                                @if($opening->is_on_accept_application == '1')
                                <a class="btn btn-medium btn-medium btn-round-edge btn-fast-blue popup-with-zoom-anim apply-now-click"
                                    href="#modal-popup2" data-designation="{{ $opening->title }}">Apply Now</a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @php $i++; @endphp

                    @endforeach
                    <!-- end accordion item -->
                </div>
            </div>
        </div>



    </div>
</section>


<!-- start modal pop-up -->
<div id="modal-popup2"
    class="zoom-anim-dialog col-11 col-xl-6 col-lg-6 col-md-8 col-sm-9 mx-auto bg-white text-center modal-popup-main padding-2-half-rem-all mfp-hide border-radius-6px sm-padding-2-half-rem-lr">

    <form class="row mt-2 needs-validation" method="Post"
        action="{{route('form.career.submit')}}" enctype="multipart/form-data"
        novalidate>
        @csrf
        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    name="name" type="text" id="name"
                    placeholder="{{__('Full Name *')}}" value="{{ old('name') }}"
                    required onkeypress="StringOnly(event)">
                @error('name')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="email" name="email" id="contact-email"
                    placeholder="{{__('E-mail address *')}}" value="{{ old('email') }}"
                    required>
                @error('email')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="text" name="mobile" id="contact-tel"
                    placeholder="{{__('Mobile Number *')}}" value="{{ old('mobile') }}"
                    required minlength="8" maxlength="14" onkeypress="NumbersOnly(event)">
                @error('phone')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="date" name="dob" id="contact-dob"
                    placeholder="{{__('Date of Birth *')}}" value="{{ old('dob') }}"
                    required>
                @error('dob')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <select
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    name="gender" id="contact-gender" required>
                    <option value="">Gender *</option>
                    <option {{ old('gender') == "Male" ? "selected" : "" }}
                        value="Male">Male</option>
                    <option {{ old('gender') == "Female" ? "selected" : "" }}
                        value="Female">Female</option>
                    <option {{ old('gender') == "Other" ? "selected" : "" }}
                        value="Other">Other</option>

                </select>
                @error('gender')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <select class="form-control" name="country" id="country" required>
                        <option value="">Country *</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->name }}" action="{{ route('front.allStates', $country->id) }}"> {{ $country->name }} </option>
                    @endforeach
                </select>
                    
                @error('country')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <div id="state_group">
                    <select class="form-control" name="state" id="state" required>
                        <option value="">State *</option>
                    </select>
                </div>
                    
                @error('state')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <div id="city_group">
                    <select class="form-control" name="city" id="city" required>
                        <option value="">City *</option>
                    </select>
                </div>

                @error('city')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <select
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    name="highest_education" id="contact-highest_education" required>
                        <option value="">Highest Education *</option>
                        <option {{ old('highest_education') == "10th" ? "selected" : "" }}
                        value="10th">10th</option>
                        <option {{ old('highest_education') == "12th" ? "selected" : "" }}
                        value="12th">12th</option>
                        <option {{ old('highest_education') == "Bachelor's degree" ? "selected" : "" }}
                        value="Bachelor's degree">Bachelor's degree</option>
                        <option {{ old('highest_education') == "Master's degree" ? "selected" : "" }}
                        value="Master's degree">Master's degree</option>
                        <option {{ old('highest_education') == "Doctorate or higher" ? "selected" : "" }}
                        value="Doctorate or higher">Doctorate or higher</option>

                </select>
                @error('highest_education')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                    <select
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    name="total_experince" id="contact-total_experince" required>
                        <option value="">Total Experience *</option>
                        <option {{ old('total_experince') == "Fresher" ? "selected" : "" }}
                        value="Fresher">Fresher</option>
                        <option {{ old('total_experince') == "Less then 1 Year" ? "selected" : "" }}
                        value="Less then 1 Year">Less than 1 Year</option>
                        <option {{ old('total_experince') == "1-2 Year" ? "selected" : "" }}
                        value="1-2 Year">1-2 Year</option>
                        <option {{ old('total_experince') == "2-3 Years" ? "selected" : "" }}
                        value="2-3 Years">2-3 Years</option>
                        <option {{ old('total_experince') == "3-4 Years" ? "selected" : "" }}
                        value="3-4 Years">3-4 Years</option>
                        <option {{ old('total_experince') == "4-5 Years" ? "selected" : "" }}
                        value="4-5 Years">4-5 Years</option>
                        <option {{ old('total_experince') == "5-6 Years" ? "selected" : "" }}
                        value="5-6 Years">5-6 Years</option>
                        <option {{ old('total_experince') == "6-7 Years" ? "selected" : "" }}
                        value="6-7 Years">6-7 Years</option>
                        <option {{ old('total_experince') == "7-8 Years" ? "selected" : "" }}
                        value="7-8 Years">7-8 Years</option>
                        <option {{ old('total_experince') == "8-9 Years" ? "selected" : "" }}
                        value="8-9 Years">8-9 Years</option>
                        <option {{ old('total_experince') == "9-10 Years" ? "selected" : "" }}
                        value="9-10 Years">9-10 Years</option>
                        <option {{ old('total_experince') == "10-11 Years" ? "selected" : "" }}
                        value="10-11 Years">10-11 Years</option>
                        <option {{ old('total_experince') == "11-12 Years" ? "selected" : "" }}
                        value="11-12 Years">11-12 Years</option>
                        <option {{ old('total_experince') == "12-13 Years" ? "selected" : "" }}
                        value="12-13 Years">12-13 Years</option>
                        <option {{ old('total_experince') == "13-14 Years" ? "selected" : "" }}
                        value="13-14 Years">13-14 Years</option>
                        <option {{ old('total_experince') == "15 + Years" ? "selected" : "" }}
                        value="15 + Years">15 + Years</option>

                </select>
                @error('total_experince')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="text" name="prefered_location" id="contact-prefered_location"
                    placeholder="{{__('Prefered Location')}}"
                    value="{{ old('prefered_location') }}" onkeypress="StringOnly(event)">
                @error('prefered_location')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="text" name="current_designation"
                    id="contact-current_designation"
                    placeholder="{{__('Current Designation *')}}"
                    value="{{ old('current_designation') }}" required onkeypress="StringOnly(event)">
                @error('current_designation')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="text" name="current_employer" id="contact-current_employer"
                    placeholder="{{__('Current Employer *')}}"
                    value="{{ old('current_employer') }}" required onkeypress="StringOnly(event)">
                @error('current_employer')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-md-6 text-left">
            <div class="form-group">
                <input
                    class="form-control input-border-bottom border-color-black-transparent bg-transparent border-radius-0px"
                    type="text" name="current_annual_ctc"
                    id="contact-current_annual_ctc"
                    placeholder="{{__('Current Annual CTC in Lakhs')}}"
                    value="{{ old('current_annual_ctc') }}" onkeypress="NumbersOnly(event)">
                @error('current_annual_ctc')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>
        <div class="col-md-6 text-left">
            <div class="form-group">
                <input type="file" class="form-control-file" name="resume" id="resume">
                @error('resume')
                <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
        </div>

        <div class="col-12"></div>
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

        <input type="hidden" name="designation" id="designation" value="">


        <div class="col-12 text-right">
            <!-- Show toastr after succesfull submit -->
            <button
                class="btn btn-large btn-dark-gray d-table d-lg-inline-block lg-margin-15px-bottom md-margin-auto-lr"
                type="submit"><span>{{ __('Send message') }}<i
                        class="feather icon-feather-send right-icon"></i></span></button>
        </div>
    </form>
</div>
<!-- end modal pop-up -->
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.apply-now-click').click(function() {
                var designation = $(this).attr('data-designation');
                $('#designation').val(designation);
            })
        });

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

            $('#contact-total_experince').change(function(){
                console.log($(this).val());
                if($(this).val() == "Fresher") {
                    $('#contact-current_annual_ctc').attr('required', false);
                } else {
                    $('#contact-current_annual_ctc').attr('required', true);
                }
            });
            
        })
    </script>
@endpush