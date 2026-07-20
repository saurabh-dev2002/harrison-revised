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
            <div class="col-lg-12">
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-5"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>

                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>

                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>

                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>

                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>

                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>

                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>

                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>

                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>
                <div class="bookshelf">
                    <div class="covers">
                        <div class="thumb book-1"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                        <div class="thumb book-2"><img src="{{asset('assets/harrison/images/book2/thumb2.jpg') }}">
                        </div>
                        <div class="thumb book-3"><img src="{{asset('assets/harrison/images/book2/thumb3.jpg') }}">
                        </div>
                        <div class="thumb book-4"><img src="{{asset('assets/harrison/images/book2/thumb1.jpg') }}">
                        </div>
                    </div>
                    <img class="shelf-img" src="{{asset('assets/harrison/images/shelf_metal.png') }}">
                </div>

            </div>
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
        $(".book-1").flipBook({
           pdfUrl:"{{asset('assets/harrison/pdf/pdf1.pdf') }}",
            lightBox:true
        });

        $(".book-2").flipBook({
            pdfUrl:"{{asset('assets/harrison/pdf/pdf2.pdf') }}",
            lightBox:true
        });

        $(".book-3").flipBook({
            pdfUrl:"{{asset('assets/harrison/pdf/pdf3.pdf') }}",
            lightBox:true
        });

        $(".book-4").flipBook({
            pdfUrl:"{{asset('assets/harrison/pdf/pdf1.pdf') }}",
            lightBox:true
        });
    })
</script> 

@endpush