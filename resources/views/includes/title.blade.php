@php
    $image = asset('assets/harrison/images/brudcrumb-banner.jpg');
    $txt = "";
    $classes = "";

    if(isset($banner) && !empty($banner)) {
        $image = asset('assets/images/'.$banner);
    }
    if(isset($title) && !empty($title)) {
        $txt = (strlen($title) > 40)?substr($title, 0, 40).'...':$title;
    }
    if(isset($extra_class)) {
        $classes = $extra_class;
    }
@endphp
{{-- breadcrumb-section class removed --}}

<section class="parallaxx inner-banner breadcrumb-section {{ $classes }}" data-parallax-background-ratio="0.5" style="background-image: url('{{ $image }}'); back">
    <div class="opacity-extra-medium"></div>
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 page-title-large text-center">
                <h1 class="alt-font text-white font-weight-500 no-margin-bottom">{{ $txt }}</h1>
                <span class="d-block text-white opacity-6 alt-font margin-5px-bottom xs-line-height-20px"><a href="{{ url('/') }}">{{__('Home')}}</a> // {{ $txt }} </span>
            </div>
        </div>
    </div>
    
</section>