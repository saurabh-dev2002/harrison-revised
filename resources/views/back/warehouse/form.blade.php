@php
    $title = $warehouse->title??old('title')??"";
    $address = $warehouse->address??old('address')??"";
    $country = $warehouse->country??old('country')??"";
    $state = $warehouse->state??old('state')??"";
    $city = $warehouse->city??old('city')??"";
    $zipcode = $warehouse->zipcode??old('zipcode')??"";
    $phone = $warehouse->phone??old('phone')??"";
    $email = $warehouse->email??old('email')??"";
    $gst_no = $warehouse->gst_no??old('gst_no')??"";
    $mr_name = $warehouse->mr_name??old('mr_name')??"";
    $other = $warehouse->other??old('other')??"";
    $status = $warehouse->status??old('status')??1;

    $action = (isset($warehouse))?route('back.warehouse.update', $warehouse->id):route('back.warehouse.store');
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($warehouse))   
        @method('PUT')
    @endif

    @include('alerts.alerts')

    <div class="form-group">
        <label for="title">{{ __('Title') }} *</label>
        <input type="text" name="title" class="form-control" id="title" placeholder="{{ __('Enter Title') }}"
            value="{{ $title }}">
    </div>

    <div class="form-group">
        <label for="address">{{ __('Address *') }}</label>
        <textarea name="address" class="form-control" id="address" rows="5" placeholder="{{ __('Enter Address') }}" required>{{ $address }}</textarea>
    </div>
    
    <!-- <div class="form-group">
        <label for="country">{{ __('Country *') }}</label>
        <input type="text" name="country" class="form-control" id="country" placeholder="{{ __('Enter Phone') }}"
            value="{{ $country }}" required>
    </div> -->

    <div class="form-group">
        <label for="country">{{ __('Country *') }}</label>
        <select name="country" class="form-control" id="country" required>
            <option value="India" @if($country == 'India') selected @endif>India</option>
            <option value="Nepal" @if($country == 'Nepal') selected @endif>Nepal</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="state">{{ __('State/Province *') }}</label>
        <input type="text" name="state" class="form-control" id="state" placeholder="{{ __('Enter State/Province') }}"
            value="{{ $state }}" required>
    </div>
    
    <div class="form-group">
        <label for="city">{{ __('City *') }}</label>
        <input type="text" name="city" class="form-control" id="city" placeholder="{{ __('Enter City') }}"
            value="{{ $city }}" required>
    </div>
    
    <div class="form-group">
        <label for="zipcode">{{ __('Zip/Postal Code *') }}</label>
        <input type="text" name="zipcode" class="form-control" id="zipcode" placeholder="{{ __('Enter Zip/Postal Code') }}"
            value="{{ $zipcode }}" required>
    </div>

    <div class="form-group">
        <label for="gst_no">{{ __('GST No.') }}</label>
        <input type="text" name="gst_no" class="form-control" id="gst_no" placeholder="{{ __('Enter GST No.') }}"
            value="{{ $gst_no }}">
    </div>

    <div class="form-group">
        <label for="mr_name">{{ __('M. R. Name') }}</label>
        <input type="text" name="mr_name" class="form-control" id="mr_name" placeholder="{{ __('Enter M. R. Name') }}"
            value="{{ $mr_name }}">
    </div>

    <div class="form-group">
        <label for="phone">{{ __('Phone') }}</label>
        <input type="text" name="phone" class="form-control" id="phone" placeholder="{{ __('Enter Phone') }}"
            value="{{ $phone }}">
    </div>

    <div class="form-group">
        <label for="email">{{ __('E-mail') }}</label>
        <input type="text" name="email" class="form-control" id="email" placeholder="{{ __('Enter E-mail') }}"
            value="{{ $email }}">
    </div>

    <div class="form-group">
        <label for="address">{{ __('Other Info') }}</label>
        <textarea name="other" class="form-control" id="other" rows="5" placeholder="{{ __('Enter Other Info') }}">{{ $other }}</textarea>
    </div>

    <div class="form-group">
        <label for="message">{{ __('Status') }} *</label>
        <select name="status" class="form-control">
            <option value="1" @if($status=='1') selected @endif>Publish</option>
            <option value="0" @if($status=='0') selected @endif>Draft</option>
        </select>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-secondary ">{{ __('Submit') }}</button>
    </div>

</form>