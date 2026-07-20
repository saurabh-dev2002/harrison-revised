@php
$title = old('name')??(isset($video))?$video->title:"";
$description = old('name')??(isset($video))?$video->description:"";
$status = old('name')??(isset($video))?$video->status:"";
$sort_order = old('name')??(isset($video))?$video->sort_order:"";
$galleries = (isset($video))?json_decode($video->videos, true):[];
$bgcolor = old('bgcolor')??(isset($video))?$video->bgcolor:"#fff";
$action = (isset($video))? route('back.gallery.videos.update', $video->id) : route('back.gallery.videos.save');
@endphp


<div class="row">
    <div class="col-lg-12">
            @include('alerts.alerts')
    </div>
</div>
<!-- Nested Row within Card Body -->
<form class="admin-form tab-form" id="gallery_images_save" action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($video) && $video->id) 
        @method('PUT')
    @endif
    <div class="row">

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }} *</label>
                        <input type="text" name="title" class="form-control item-name"
                            id="name" placeholder="{{ __('Enter Name') }}"
                            value="{{ $title }}" required>
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Description') }}</label>
                        <textarea name="description" id="description"
                            class="form-control"
                            placeholder="{{ __('Short Description') }}"
                            >{{ $description }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card" id="video_section">
                <div class="card-body">
                    <div class="form-group">
                        <label for="bgcolor">{{ __('Background Color') }} *</label>
                        <input type="color" name="bgcolor" class="" id="bgcolor" value="{{ $bgcolor }}">
                    </div>

                    <div class="form-group pb-0  mb-0">
                        <label>{{ __('Yotube thumbnails') }} </label>
                    </div>
                    <div class="form-group pb-0 pt-0 mt-0 mb-0">
                        <div id="gallery-images" class="text-center pt-4"  style="@if($bgcolor) background-color: {{ $bgcolor }}  @endif">
                            <div class="d-inline">
                                @foreach($galleries as $key => $gallery)
                                <div class="single-g-item d-inline-block text-center m-2">
                                        <span class="remove-gallery-img">
                                            <i class="fas fa-trash gallery_images_old_file_remove" action="{{ route('back.gallery.videos.index.delete', ['id' => $video->id, 'index' => $key]) }}" csrf="{{ csrf_token() }}"></i>
                                        </span>
                                        <a class="popup-link" href="{{ asset('assets/images/'.$gallery['image']) }}">
                                            <img class="admin-gallery-img" src="{{ asset('assets/images/'.$gallery['image']) }}"
                                                alt="No Image Found">
                                        </a>
                                        <input type="text" name="old_titles[{{ $key }}]" class="form-control m-1" value="{{ $gallery['title'] }}" placeholder="Title">
                                        <input type="text" name="old_links[{{ $key }}]" class="form-control m-1" value="{{ $gallery['link'] }}" placeholder="Youtube Link">
                                </div>
                                @endforeach
                            </div>
                            <div class="d-inline gallery_images_view">
                            </div>
                        </div>
                    </div>
                    <div class="form-group position-relative ">
                        <label class="file">
                            <input type="file"  accept="image/*"  name="galleries[]" id="gallery_videos_file" aria-label="File browser example" accept="image/*" title="YouTube Link" multiple>
                            <span class="file-custom text-left">{{ __('Upload YouTube Videos...') }}</span>
                        </label>
                        <br>
                        <span class="mt-1 text-info">{{ __('Image Size Should Be 800 x 800. or square size') }}</span>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label for="status">{{ __('Status') }} *</label>
                        <select name="status" class="form-control" id="status" required>
                            <option value="1" @if($status==1) selected @endif>Active</option>
                            <option value="0" @if($status==2) selected @endif>Inactive</option>
                        <select>
                    </div>
                    <div class="form-group">
                        <label for="sort_order">{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" class="form-control"
                            id="sort_order" placeholder="{{ __('Enter Sorting Order Number') }}"
                            value="{{ $sort_order }}" value="1" min="1">
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <button class="btn btn-primary btn-lg btn-block">Save</button>
                </div>
            </div>
        </div>

    </div>
</form>

@push('scripts')
<script>
    $(document).ready(function() {
        $(document).on("change" , "#bgcolor" , function(){
            $('#gallery-images').css('background-color', $(this).val());
        });
    });
</script>
@endpush