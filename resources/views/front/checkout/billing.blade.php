@extends('master.front')

@section('title')
    {{__('Billing')}}
@endsection

@section('content')
    <!-- Page Title-->
  @include('includes.title', ['banner' => '', 'title'=>'Billing address'])

  @php $countries = OrderHelper::getAllCountries(); @endphp

  <!-- Page Content-->
  <div class="container padding-bottom-3x padding-top-2x mb-1 checkut-page">
    <div class="row">
      <!-- Billing Adress-->
      <div class="col-xl-9 col-lg-8">
        <div class="steps flex-sm-nowrap mb-5"><a class="step active" href="{{route('front.checkout.billing')}}">
          <h4 class="step-title">1. {{__('Billing Address')}}:</h4>
          </a><a class="step" href="javascript:;">
          <h4 class="step-title">2. {{__('Shipping Address')}}:</h4>
          </a><a class="step" href="{{route('front.checkout.payment')}}">
          <h4 class="step-title">3. {{__('Review and pay')}}</h4>
          </a>
        </div>


        @include('includes.alert')

        <div class="card">
            <div class="card-body">
                <h6>{{__('Billing Address')}}</h6>

          <form id="checkoutBilling" action="{{route('front.checkout.store')}}" method="POST">
            @csrf
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-fn">{{__('First Name')}}<span>*</span></label>
              <input class="form-control" name="bill_first_name" type="text" required id="checkout-fn" value="{{ old('bill_first_name')??Session::get('billing_address')['bill_first_name']??$user->first_name??'' }}">
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-ln">{{__('Last Name')}}</label>
              <input class="form-control" name="bill_last_name" type="text" required id="checkout-ln" value="{{isset($user) ? old('bill_last_name')??Session::get('billing_address')['bill_last_name']??$user->last_name : old('bill_last_name')??Session::get('billing_address')['bill_last_name']??'' }}">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout_email_billing">{{__('E-mail Address')}}<span>*</span></label>
              <input class="form-control" name="bill_email"  type="email" required id="checkout_email_billing" value="{{isset($user) ? old('bill_email')??Session::get('billing_address')['bill_email']??$user->email : old('bill_email')??Session::get('billing_address')['bill_email']??'' }}">
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-phone">{{__('Phone Number')}}<span>*</span></label>
              <input class="form-control" name="bill_phone" type="text" id="checkout-phone" required value="{{isset($user) ? old('bill_phone')??Session::get('billing_address')['bill_phone']??$user->phone : old('bill_phone')??Session::get('billing_address')['bill_phone']??'' }}">
            </div>
          </div>
        </div>
        @if (PriceHelper::CheckDigital())
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-address1">{{__('Address')}} 1<span>*</span></label>
              <input class="form-control" name="bill_address1" required type="text" id="checkout-address1" value="{{isset($user) ? old('bill_address1')??Session::get('billing_address')['bill_address1']??$user->bill_address1 : old('bill_address1')??Session::get('billing_address')['bill_address1']??'' }}">
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-address2">{{__('Address')}} 2</label>
              <input class="form-control" name="bill_address2" type="text" id="checkout-address2" value="{{isset($user) ? old('bill_address2')??Session::get('billing_address')['bill_address2']??$user->bill_address2 : old('bill_address2')??Session::get('billing_address')['bill_address2']??'' }}">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label for="checkout-company">{{__('Company')}}</label>
              <input class="form-control" name="bill_company" type="text" id="checkout-company" value="{{isset($user) ? old('bill_company')??Session::get('billing_address')['bill_company']??$user->bill_company : old('bill_company')??Session::get('billing_address')['bill_company']??'' }}">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-country">{{ __('Country') }}<span>*</span></label>
              <select class="form-control" required name="bill_country" id="country">
                    <option value="">Country *</option>
                    {{-- @foreach($countries as $country)
                        <option value="{{ $country->name }}" action="{{ route('front.allStates', $country->id) }}"> {{ $country->name }} </option>
                    @endforeach --}}
                    <option value="India" action="{{ route('front.allStates', 1) }}"> India </option>
               </select>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-city">{{__('State/Province')}}<span>*</span></label>
              <div id="state_group">
                <select class="form-control" required name="bill_state" id="state">
                    <option selected value="">{{__('Choose State')}}</option>
                </select>
               </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
            <small style="color:red;">*Apologies, but we are currently not accepting online orders internationally. We'll soon be beginning the same. You can place offline orders in the interim. We appreciate your interest in Harrison Products and thank you for your patience. </small>
              </div>
            </div>
          </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-city">{{__('City')}}<span>*</span></label>
              <div id="city_group">
                <select class="form-control" required name="bill_city" id="city">
                    <option selected value="">{{__('Choose City')}}</option>
                </select>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label for="checkout-zip">{{__('Zip/Postal Code')}}<span>*</span></label>
              <input class="form-control" name="bill_zip" type="text" id="checkout-zip" value="{{isset($user) ? old('bill_zip')??Session::get('billing_address')['bill_zip']??$user->bill_zip : old('bill_zip')??Session::get('billing_address')['bill_zip']??'' }}" minlength="6" minlength="10" required>
            </div>
          </div>
        </div>
        @endif




        <div class="form-group">
          <div class="custom-control custom-checkbox">
            <input class="custom-control-input" type="checkbox" id="same_address" name="same_ship_address" {{(Session::has('bill_and_ship_is_same') && Session::get('bill_and_ship_is_same')) ? 'checked' : ''}} >
            <label class="custom-control-label" for="same_address">{{__('Shipping and Billing address is same?')}}</label>
          </div>
        </div>

        @if ($setting->is_privacy_trams == 1)
        <div class="form-group">
          <div class="custom-control custom-checkbox">
            <input class="custom-control-input" type="checkbox" id="trams__condition" >
            <label class="custom-control-label" for="trams__condition">This site is protected by reCAPTCHA and the <a href="{{$setting->policy_link}}" target="_blank">Privacy Policy</a> and <a href="{{$setting->terms_link}}" target="_blank">Terms of Service</a> apply.</label>
          </div>
        </div>
        @endif

        <div class="d-flex justify-content-between paddin-top-1x mt-4">
            <a class="btn btn-dark-gray btn-fancy" href="{{route('front.cart')}}"><i class="fa fa-arrow-left"></i> {{__('Back To Cart')}}</a>
            @if ($setting->is_privacy_trams == 1)
            <button disabled id="continue__button" class="btn btn-dark-gray btn-fancy" type="button">{{__('Continue')}} <i class="fa fa-arrow-right"></i></button>
            @else
            <button class="btn btn-dark-gray btn-fancy" type="submit">{{__('Continue')}} <i class="fa fa-arrow-right"></i></button>
            @endif
          </div>
        </form>
            </div>
        </div>
      </div>
      <!-- Sidebar          -->
      @include('includes.checkout_sitebar',$cart)
    </div>
  </div>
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
                let html = `<select class="form-control" name="bill_state" id="state" required><option value="">State *</option>`;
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
                                html = `<input class="form-control" name="bill_state" type="text" id="state" placeholder="State *" value="" required="">`;
                                city_html = `<input class="form-control" name="bill_city" type="text" id="city" placeholder="City *" value="" required="">`;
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
                let html = `<select class="form-control" name="bill_city" id="city" required><option value="">City *</option>`;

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
                                html = `<input class="form-control" name="bill_city" type="text" id="city" placeholder="City *" value="" required="">`;  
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
                    html = `<input class="form-control" name="bill_city" type="text" id="other_city" placeholder="City *" value="" required="">`;  
                    $('#city_group').append(html);
                } else {
                    $(this).attr('name', 'bill_city');
                    $('#other_city').remove();
                }
            });
        })
    </script>
@endpush
