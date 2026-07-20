@php

    $photo = $testimonial->photo??'dummy-user.jpg';
    $name = $testimonial->name??old('name');
    $subject = $testimonial->subject??old('subject');
    $message = $testimonial->message??old('message');
    $status = $testimonial->status??old('status');
    $type = $testimonial->type??old('type');

    $action = (isset($testimonial))?route('back.testimonial.update', $testimonial->id):route('back.testimonial.store');
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($testimonial))   
        @method('PUT')
    @endif

    @include('alerts.alerts')

    <div class="form-group">
        <label id="slider_text"  for="file">{{ __('Photo') }} *</label>
        <br>
            <img class="admin-img" src="{{  asset('assets/images/'.$photo) }}"
                alt="No Image Found">
        <br>
        <span id="chenge_label2" class="mt-1">{{ __('Image Size Should Be 350 x 350 ') }}</span>
    </div>
    <div class="form-group position-relative">
        <label class="file">
            <input type="file" accept="image/*" class="upload-photo" name="photo" id="file"
                aria-label="File browser example">
            <span class="file-custom text-left">{{ __('Upload File') }}</span>
        </label>
    </div>

    <div class="form-group">
        <label for="name">{{ __('Name') }} *</label>
        <input type="name" name="name" class="form-control" id="name" placeholder="{{ __('Enter Name') }}"
            value="{{ $name }}">
    </div>

    <div class="form-group">
        <label for="subject">{{ __('Subject') }}</label>
        <input type="subject" name="subject" class="form-control" id="subject" placeholder="{{ __('Enter Subject') }}"
            value="{{ $subject }}">
    </div>


    <div class="form-group">
        <label for="message">{{ __('Message') }} *</label>
        <textarea name="message" id="message" class="form-control" rows="5"
            placeholder="{{ __('Enter Message') }}">{{ $message }}</textarea>
    </div>

    <div class="form-group">
        <label for="message">{{ __('Type') }} *</label>
        <select name="type" class="form-control">
            <option value="main" @if($type=='main') selected @endif>Main</option>
            <option value="become-a-dealer" @if($type=='become-a-dealer') selected @endif>Become a Dealer</option>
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