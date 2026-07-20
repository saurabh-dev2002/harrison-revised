@extends('master.front')

@section('title')
Gallery
@endsection

@section('meta')
<meta name="keywords" content="">
<meta name="description" content="">
@endsection

@section('content')
<!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Gallery'])

<!-- start section -->
<section class="padding-ten-lr lg-no-padding-lr">
    <div class="container">
    @php $i = 1; @endphp
    @foreach($images as $image)
        @php $galleries = array_reverse(json_decode($image->images, true)); @endphp
        <div class="row justify-content-center @if($i != 1) mt50 @endif">
            <h5 class="alt-font font-weight-500 text-extra-dark-gray">{{ $image->title }}</h5>
            <p class="lg-w-100">
                {{ $image->description }}
            </p>
            
            @if(count($galleries))
            <div class="col-lg-12">
                <ul
                    class="portfolio-overlay gallery-size portfolio-wrapper grid grid-loading grid-4col xl-grid-4col lg-grid-4col md-grid-2col sm-grid-2col xs-grid-1col gutter-extra-large text-center">
                    <li class="grid-sizer"></li>
                    <!-- start lightbox gallery item -->
                    @foreach($galleries as $gallery)
                    <li class="grid-item wow animate__fadeIn">
                        <a href="{{ asset('assets/images/'.$gallery['image']) }}" title="{{ $gallery['title'] }}"
                            data-group="lightbox-gallery" class="lightbox-group-gallery-item">
                            <div class="portfolio-box">
                                <div class="portfolio-image bg-gradient-sky-blue-pink">
                                    <img src="{{ asset('assets/images/'.$gallery['image']) }}"
                                        alt="{{ $gallery['title'] }}" />                                
                                    <div
                                        class="portfolio-hover justify-content-end d-flex flex-column padding-50px-tb lg-padding-30px-tb xs-padding-15px-tb">
                                        <p>
                                            {{ $gallery['title'] }}
                                        </p>
                                        <i
                                            class="feather icon-feather-zoom-in portfolio-plus-icon font-weight-300 text-white absolute-middle-center icon-small move-top-bottom">
                                        </i>
                                    </div>                               
                                </div>
                            </div>
                            
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

        </div>

        @php $i++; @endphp
    @endforeach

    </div>

</section>
<!-- end section -->

@if($images->hasPages())
    <section class="video_sc_4">
    {!! $images->links() !!}
    </section>
@endif

@endsection