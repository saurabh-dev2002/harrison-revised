@php
    $title = $office->title??old('title');
    $address = $office->address??old('address');
    $phone = $office->phone??old('phone');
    $email = $office->email??old('email');
    $other = $office->other??old('other');
    $sort_order = $office->sort_order??old('sort_order')??0;
    $is_featured = $office->is_featured??old('is_featured')??0;
    $status = $office->status??old('status');

    $action = (isset($office))?route('back.office.update', $office->id):route('back.office.store');
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($office))   
        @method('PUT')
    @endif

    @include('alerts.alerts')

    <div class="form-group">
        <label for="title">{{ __('Title') }} *</label>
        <input type="text" name="title" class="form-control" id="title" placeholder="{{ __('Enter Title') }}"
            value="{{ $title }}">
    </div>

    <div class="form-group">
        <label for="address">{{ __('Address') }}</label>
        <textarea name="address" class="form-control" id="address" rows="5" placeholder="{{ __('Enter Address') }}">{{ $address }}</textarea>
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
        <label for="address">{{ __('Other') }}</label>
        <textarea name="other" class="form-control" id="other" rows="5" placeholder="{{ __('Enter Other Info') }}">{{ $other }}</textarea>
    </div>

    <div class="form-group">
        <label for="sort_order">{{ __('Sort Order') }}</label>
        <input type="number" name="sort_order" class="form-control" id="sort_order" placeholder="{{ __('Enter Subject') }}"
            value="{{ $sort_order }}">
    </div>

    <div class="form-group">
        <label for="is_featured">{{ __('Show on Home Page?') }} *</label>
        <select name="is_featured" class="form-control">
            <option value="0" @if($is_featured==0) selected @endif>No</option>
            <option value="1" @if($is_featured==1) selected @endif>Yes</option>
        </select>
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