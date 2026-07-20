@extends('master.front')

@section('title')
Brochure
@endsection

@section('meta')
<meta name="keywords" content="">
<meta name="description" content="">

@endsection

@section('content')
<!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Brochure', 'extra_class' => ""])

<section class="brochure_bg" style="@if(!empty($video->bgcolor)) background-color: {{ $video->bgcolor }}; @endif">
    <div class="container">
        <div class="row">
            @foreach($categories as $category)
            <div class="col-6 col-md-6">
                    <div class="bookshelf">
                        <div class="covers">
                        @foreach($category->brochures as $key => $brochure)
                            
                            @if(($key + 1) % 5 == 0)
                                </div>
                                <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_glass.png') }}">
                            </div>
                            <div class="bookshelf">
                                <div class="covers">
                                    <div class="thumb book-brochure" brochure-path="{{asset('assets/images/'.$brochure->catalogue) }}">
                                        <img src="{{asset('assets/images/'.$brochure->photo) }}">
                                    </div>
                            @else
                                <div class="thumb book-brochure" brochure-path="{{asset('assets/images/'.$brochure->catalogue) }}">
                                    <img src="{{asset('assets/images/'.$brochure->photo) }}">
                                </div>
                            @endif
                        @endforeach
                        </div>
                        <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_glass.png') }}">
                    </div>
                </div>
                @endforeach

        </div>
    </div>
</section>


@endsection

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/front/harrison/css/flipbook.style.css') }}">
@endpush

@push('scripts')

<script type="text/javascript" src="{{asset('assets/front/harrison/js/flipbook.min.js') }}"></script>


<script type="text/javascript">
// pdf flip

    $(document).ready(function () {
        $('.book-brochure').each(function(){
            $(this).flipBook({
                pdfUrl: $(this).attr('brochure-path'),
                lightBox: true
            });
        })
    })
</script> 

@endpush