@php
    $photo = $brochure->photo??'placeholder.png';
    $catalogue = $brochure->catalogue??'placeholder.png';
    $title = $brochure->title??old('title');
    $sort_order = $brochure->sort_order??old('sort_order')??0;
    $is_featured = $brochure->is_featured??old('is_featured')??0;
    $status = $brochure->status??old('status');
    $category_id = $brochure->category_id??old('category_id');

    $action = (isset($brochure))?route('back.brochure.update', $brochure->id):route('back.brochure.store');
@endphp

<form class="admin-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">

    @csrf

    @if(isset($brochure))   
        @method('PUT')
    @endif

    @include('alerts.alerts')


    <div class="form-group">
        <label for="title">{{ __('Title') }} *</label>
        <input type="title" name="title" class="form-control" id="title" placeholder="{{ __('Enter Title') }}"
            value="{{ $title }}" required>
    </div>

    <div class="form-group">
        <label id="slider_text"  for="file">{{ __('Photo') }} *</label>
        <br>
            <img class="admin-img" src="{{  asset('assets/images/'.$photo) }}"
                alt="No Image Found">
        <br>
        <span id="chenge_label2" class="mt-1">{{ __('Image Size Should Be 186 x 84 ') }}</span>
    </div>
    <div class="form-group position-relative">
        <label class="file">
            <input type="file" accept="image/*" class="upload-photo" name="photo" id="file"
                aria-label="File browser example">
            <span class="file-custom text-left">{{ __('Upload File') }}</span>
        </label>
    </div>
    
    <div class="form-group">
        <!-- <a href="{{  asset('assets/images/'.$catalogue) }}" target="_blank">Click to view Brochure</a> -->
        <div class="col-lg-6">
            <embed
                src="{{  asset('assets/images/'.$catalogue) }}"
                type="application/pdf"
                width="100%"
                height="100%"
            />
        </div>
    </div>
    <div class="form-group position-relative">
        <label class="file">
            <input type="file" accept="" class="upload-photo" name="catalogue" id="catalogue"
                aria-label="File browser example">
            <span class="file-custom text-left">{{ __('Upload Brochure File') }}</span>
        </label>
    </div>

    <div class="form-group">
        <label for="category_id">{{ __('Select Category') }} *</label>
        <select name="category_id" id="category_id" class="form-control" required>
            <option value="">{{__('Select Category')}}</option>
            @foreach(DB::table('brochure_categories')->whereStatus('1')->get() as $category)
            <option value="{{ $category->id }}" @if($category->id == $category_id) selected @endif >{{ $category->title }}</option>
            @endforeach
        </select>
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