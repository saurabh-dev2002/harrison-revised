@extends('master.front')

@section('title')
Our Clients
@endsection

@section('meta')
<meta name="keywords" content="">
<meta name="description" content="">
@endsection

@section('content')
 <!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Our Clients'])

<section class="our_client">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="logos">
                    <ul>
                        @foreach($clients as $client)
                        <li>
                            <img src="{{ asset('assets/images/'.$client->photo) }}">
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection