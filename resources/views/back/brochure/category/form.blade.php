@php
    $title = $category->title??old('title');
    $sort_order = $category->sort_order??old('sort_order')??0;
    $is_featured = $category->is_featured??old('is_featured')??0;
    $status = $category->status??old('status');

    $action = (isset($category))?route('back.brochurecategory.update', $category->id):route('back.brochurecategory.store');
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($category))   
        @method('PUT')
    @endif

    @include('alerts.alerts')


    <div class="form-group">
        <label for="title">{{ __('Title') }} *</label>
        <input type="title" name="title" class="form-control" id="title" placeholder="{{ __('Enter Title') }}"
            value="{{ $title }}">
    </div>
    <div class="form-group">
        <label for="sort_order">{{ __('Sort Order') }}</label>
        <input type="sort_order" name="sort_order" class="form-control" id="sort_order" placeholder="{{ __('Enter Subject') }}"
            value="{{ $sort_order }}">
    </div>

    <div class="form-group">
        <label for="is_featured">{{ __('Is Featured?') }} *</label>
        <select name="is_featured" class="form-control">
            <option value="0" @if($is_featured=='0') selected @endif>No</option>
            <option value="1" @if($is_featured=='1') selected @endif>Yes</option>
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