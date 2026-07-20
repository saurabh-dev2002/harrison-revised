@extends('master.back')

@section('content')

<!-- Start of Main Content -->
<div class="container-fluid">
<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('View Inquiry') }}</b> </h3>
                <a class="btn btn-primary btn-sm" href="{{ route('back.product.inquires') }}"><i class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
            </div>
        </div>
    </div>

    @php
        $item = json_decode($inquiry->item);
    @endphp
	<!-- Form -->
	<div class="row">

		<div class="col-xl-12 col-lg-12 col-md-12">

			<div class="card ">
				<div class="card-body">
					<!-- Nested Row within Card Body -->
					<div class="row justify-content-center">
						<div class="col-lg-12">
                            <div class="row">
                                <div class="col-2">
                                    <a href="javascript:void(0)">
                                        <img src="{{ $item->thumbnail ? asset('assets/images/'.$item->thumbnail) : asset('assets/images/placeholder.png') }}" height="100px">
                                    </a>
                                </div>
                                <div class="col-6">
                                    <strong>{{ $item->name }}</strong>
                                    <p>{{ $item->sku }}</p>
                                </div>
                            </div>
                            <hr>

                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th>Date</th>
                                        <td>{{ $inquiry->created_at->format('d-m-Y h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $inquiry->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $inquiry->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $inquiry->phone }}</td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $inquiry->address }}</td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td>{{ $inquiry->city }}</td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td>{{ $inquiry->state }}</td>
                                    </tr>
                                    <tr>
                                        <th>Country</th>
                                        <td>{{ $inquiry->country }}</td>
                                    </tr>
                                    <tr>
                                        <th>Message</th>
                                        <td>{{ $inquiry->message }}</td>
                                    </tr>
                                </tbody>
                            </table>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>

</div>
<!-- End of Main Content -->

@endsection