@extends('master.back')

@section('content')

<!-- Start of Main Content -->
<div class="container-fluid">

	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Edit FlashNews') }}</b></h3>
                <a class="btn btn-primary btn-sm" href="{{route('back.flashnews.index')}}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
            </div>
        </div>
    </div>

    <!-- DataTales -->
	<div class="card shadow mb-4">
		<div class="card-body">
            @include('back.flashnews.form', $flashnews)
        </div>
    </div>
</div>

@endsection