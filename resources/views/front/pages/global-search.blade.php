@extends('master.front')

@section('title')
Search - {{ $search }}
@endsection

@section('meta')
<meta name="keywords" content="">
<meta name="description" content="">
@endsection

@section('content')
 <!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Search - '.$search ])

 
<section class="our_client global-search">
    <div class="container">
        <div class="row g-3">
            <div class="col-lg-12">
                @forelse($data as $key => $value)
                <div class="card mb-3">
                    <div class="card-body">
                        <a href="{{ $value['slug'] }}">
                            <h6 class="card-subtitle mb-2 text-muted">{{ $value['title'] }}</h6>
                        </a>
                        <p class="mb-3">{!! $value['description'] !!}</p>
                        <cite title="{{ $value['type'] }}">{{ ucwords($value['type']) }}</cite>
                            <a href="{{ $value['slug'] }}" class="card-link btn btn-link"> Click to view ...</a>
                        
                    </div>
                </div>
                @empty
                <p class="text-center">Sorry! No result found.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

@endsection