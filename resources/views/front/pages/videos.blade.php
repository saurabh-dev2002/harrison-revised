@extends('master.front')

@php 
if(!isset($pgTitle) || empty($pgTitle) ) {
    $pgTitle = "Videos";
}
@endphp 

@section('title')
{{$pgTitle }}
@endsection

@section('meta')
<meta name="keywords" content="">
<meta name="description" content="">
@endsection

@section('content')
<!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=> $pgTitle  , 'extra_class' => "video_sec"])

@foreach($videos as $video)
        @php $galleries = array_reverse(json_decode($video->videos, true)); @endphp
        <section class="" style="padding: 50px 0; @if(!empty($video->bgcolor)) background-color: {{ $video->bgcolor }}; @endif">
            <div class="container">
                <div class="row">

                    <div class="video_title">
                        <h3>{{ $video->title }}</h3>
                    </div>

                    @foreach($galleries as $gallery)
                    <div class="col-12 col-xl-4 col-md-3 text-center fit-videos sm-margin-30px-bottom">
                        <!-- start youtube video -->
                        <div class="video-frame wow animate__fadeIn" data-wow-delay="0.1s"
                            style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn;">
                            <img src="{{ asset('assets/images/'.$gallery['image']) }}" alt="" data-no-retina="">
                            <a href="{{ $gallery['link'] }}"
                                class="popup-youtube absolute-middle-center video-icon-box video-icon-large">
                                <span class="video-icon bg-white box-shadow-extra-large">
                                    <i class="fa fa-play" aria-hidden="true"></i>
                                </span>
                            </a>
                            <span class="vi_title">{{ $gallery['title']??"" }}</span>
                        </div>
                        <!-- end youtube video -->
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
@endforeach

<!-- end section -->
    @if($videos->hasPages())
        <section class="video_sc_4">
        {!! $videos->links() !!}
        </section>
    @endif
@endsection