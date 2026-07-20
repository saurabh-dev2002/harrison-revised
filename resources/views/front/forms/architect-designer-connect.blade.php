@extends('master.front')
@section('meta')
<meta name="keywords" content="{{$setting->meta_keywords}}">
<meta name="description" content="{{$setting->meta_description}}">
@endsection
@section('title')
{{__('Become a Dealer')}}
@endsection

@section('content')
 <!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Harrison Architect/Interior Designer Search'])

@include('includes.alert')

<section class="architec-desiner cover-background big-section xs-no-padding-tb xs-border-tb border-color-medium-gray wow animate__fadeIn bg2-b" style="animation-name: fadeIn;">
    <div class="container xs-no-padding-lr">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12 text-center wow animate__fadeIn" style="visibility: visible; animation-name: fadeIn;">
                <!-- <span class="alt-font font-weight-500 text-uppercase d-block margin-10px-bottom">Search</span> -->
                <h5>More collaboration. Fewer complications. Better outcomes.</h5>
            </div>
        </div>


        
        <div class="row justify-content-center justify-content-lg-end">
            <div class="col-12 col-lg-6 col-md-6 col-sm-12 mb-20">
                <div class="equal-height bg-white box-shadow-large border-radius-6px padding-3-rem-tb padding-3-rem-lr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">
                    <div class="row align-items-center justify-content-center mx-lg-0">
                        <div class="col-xl-12 sm-margin-20px-tb ">
                            <h6 class="alt-font text-extra-dark-gray font-weight-500 text-center"><span class="font-weight-600">Search for an Architect/ Interior Designer</span></h6>
                                
                            <div class="interior-designer-list">
                                <ul>
                                    <li>Harrison's Architect/Interior designer connect feature makes collaboration easy by streamlining workflows & enhancing project efficiency.</li>
                                    <li>Streamlined search process with options to connect with experts from your region</li>
                                    <li>Ability to interact with multiple experts before you decide the best one that suits you.</li>
                                    <li> Reduced timeline and no strain on quality & commitment issues.</li>
                                    <!-- <a href="#" class="btn btn-small btn-dark-gray">DISCOVER VISUALIZER</a> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                <div class="equal-height bg-white box-shadow-large border-radius-6px padding-3-rem-tb padding-3-rem-lr sm-padding-5-rem-all xs-padding-3-half-rem-lr xs-padding-6-rem-tb xs-no-border-radius">
                    <form id="project-contact-form" class="needs-validation" method="Post" action="{{route('form.architect-designer-connect.save')}}" novalidate>
                    @csrf
                        <!-- <div class="row row-cols-1 row-cols-md-2"> -->
                        <div class="">
                            <!-- <div class="col margin-4-rem-bottom sm-margin-25px-bottom"> -->
                                <input class="form-control medium-input bg-white required" name="name" type="text" id="name"
                            placeholder="{{__('Your Name *')}}" value="{{ old('name') }}" required onkeypress="StringOnly(event)">
                            @error('name')
                                <p class="text-danger">{{$message}}</p>
                            @enderror

                                <input class="form-control medium-input bg-white required" type="email" name="email" id="email"
                            placeholder="{{__('Your E-mail address *')}}" value="{{ old('email') }}" required>
                            @error('email')
                                <p class="text-danger">{{$message}}</p>
                            @enderror

                            <input class="form-control medium-input bg-white " type="text" name="phone" id="contact-city"
                            placeholder="{{__('Phone *')}}" value="{{ old('phone') }}" required onkeypress="NumbersOnly(event)">
                            @error('phone')
                                <p class="text-danger">{{$message}}</p>
                            @enderror

                            <select class="form-control medium-input bg-white" name="country" id="country" required>
                                <option value="">Country *</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->name }}" action="{{ route('front.allStates', $country->id) }}"> {{ $country->name }} </option>
                                @endforeach
                            </select>
                                        
                            @error('country')
                            <span class="text-danger">{{$message}}</span>
                            @enderror

                            <div id="state_group">
                                <select class="form-control medium-input bg-white" name="state" id="state" required>
                                    <option value="">State *</option>
                                </select>
                                @error('state')
                                    <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>

                            <div id="city_group">
                                <select class="form-control medium-input bg-white" name="city" id="city" required>
                                    <option value="">City *</option>
                                </select>
                                @error('city')
                                    <p class="text-danger">{{$message}}</p>
                                @enderror
                            </div>
                            <!-- </div> -->
                            <!-- <div class="col margin-4-rem-bottom sm-margin-20px-bottom"> -->
                                <select class="select form-control" name="design_plans" required>
                                    <option value="">Design/Plans *</option>
                                    <option {{ old('design_plans') == "Permits" ? "selected" : "" }} value="Permits">Permits</option>
                                    <option {{ old('design_plans') == "Construction Managment" ? "selected" : "" }} value="Construction Managment">Construction Managment</option>
                                    <option {{ old('design_plans') == "Consulting" ? "selected" : "" }} value="Consulting">Consulting</option>
                                </select>
                                @error('design_plans')
                                    <p class="text-danger">{{$message}}</p>
                                @enderror
                            <!-- </div> -->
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
                            <div class="col text-left sm-margin-20px-bottom form-check">
                                <input type="checkbox" name="terms_condition" id="terms_condition" value="1" class="terms-condition d-inline-block align-top w-auto mb-0 margin-10px-right margin-5px-top form-check-input required" required>
                                <label for="terms_condition" class="text-small d-inline-block align-top w-85 md-w-90 xs-w-85 form-check-label">I accept the terms &amp; conditions and I understand that my data will be hold securely in accordance with the <a href="{{ url('privacy-policy') }}" target="_blank" class="text-decoration-underline text-extra-dark-gray">privacy policy</a>.</label>
                            </div>
                        
                            <div class="col text-center text-md-right mt-5">
                                <button id="project-contact-us-button" class="btn btn-medium btn-fancy btn-gradient-sky-blue-pink mb-0" type="submit">Submit Details</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection



@push('scripts')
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
                let html = `<select class="form-control medium-input bg-white" name="state" id="state" required><option value="">State *</option>`;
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
                                html = `<input class="form-control medium-input bg-white" name="state" type="text" id="state" placeholder="State *" value="" required="">`;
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
                let html = `<select class="form-control medium-input bg-white" name="city" id="city" required><option value="">City *</option>`;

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
                                html = `<input class="form-control medium-input bg-white" name="city" type="text" id="city" placeholder="City *" value="" required="">`;  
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
                    html = `<input class="form-control medium-input bg-white" name="city" type="text" id="other_city" placeholder="City *" value="" required="">`;  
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
