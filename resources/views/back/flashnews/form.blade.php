@php
    $title = $flashnews->title??old('title')??"";
    $text = $flashnews->text??old('text')??"";
    $url = $flashnews->url??old('url')??"";
    $status = $flashnews->status??old('status')??1;

    $action = (isset($flashnews))?route('back.flashnews.update', $flashnews->id):route('back.flashnews.store');
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($flashnews))   
        @method('PUT')
    @endif

    @include('alerts.alerts')

    <div class="form-group">
        <label for="title">{{ __('Title') }} *</label>
        <input type="text" name="title" class="form-control" id="title" placeholder="{{ __('Enter Title') }}"
            value="{{ $title }}">
    </div>

    <div class="form-group">
        <label for="text">{{ __('Text *') }}</label>
        <textarea name="text" class="form-control" id="text" rows="5" placeholder="{{ __('Enter Text') }}" required>{{ $text }}</textarea>
    </div>
    
   

    <div class="form-group">
        <label for="url">{{ __('Other Info') }}</label>
        <textarea name="url" class="form-control" id="url" rows="5" placeholder="{{ __('Enter Url') }}">{{ $url }}</textarea>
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