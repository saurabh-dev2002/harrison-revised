@extends('master.back')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>Edit - {{ $image->title }}</b> </h3>
                <div class="right">
                    <a class="btn btn-primary btn-sm" href="{{route('back.gallery.images')}}"><i class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
                    <button class="btn btn-primary btn-sm" href="{{route('back.gallery.images.update', $image->id)}}" onclick="document.getElementById('gallery_images_save').submit()"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->

    @include('back.gallery.images.form')

</div>

@endsection