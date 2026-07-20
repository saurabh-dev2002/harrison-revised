@extends('master.back')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
	<div class="card mb-4">
		<div class="card-body">
			<div class="d-sm-flex align-items-center justify-content-between">
				<h3 class="mb-0 bc-title"><b>{{ __('Update Variation') }}</b> </h3>
				<a class="btn btn-primary btn-sm" href="{{route('back.sub-variations.index')}}"><i class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
			</div>
		</div>
	</div>

	<!-- Form -->
	<div class="row">

		<div class="col-xl-12 col-lg-12 col-md-12">

			<div class="card o-hidden border-0 shadow-lg">
				<div class="card-body ">
					<!-- Nested Row within Card Body -->
					<div class="row justify-content-center">
						<div class="col-lg-12">
							<form class="admin-form" action="{{ route('back.sub-variations.update', $subVariation->id) }}" method="POST" enctype="multipart/form-data">
								@csrf
								@method('PUT')

								@include('alerts.alerts')

								<div class="form-group">
									<label for="variation_id">{{ __('Select Variation') }} *</label>
									<select name="variation_id" id="variation_id" class="form-control" required>
										@foreach($variations as $variation)
										<option value="{{ $variation->id }}" {{ $subVariation->variation_id == $variation->id ? 'selected' : '' }}>
											{{ $variation->name }}
										</option>
										@endforeach
									</select>
								</div>

								<div class="form-group">
									<label for="name">{{ __('Name') }} *</label>
									<input type="text" name="name" class="form-control" id="name"
										value="{{ $subVariation->name }}" required>
								</div>

								<div class="form-group">
									<label for="status">{{ __('Status') }} *</label>
									<select name="status" id="status" class="form-control" required>
										<option value="1" {{ $subVariation->status == 1 ? 'selected' : '' }}>Active</option>
										<option value="0" {{ $subVariation->status == 0 ? 'selected' : '' }}>Inactive</option>
									</select>
								</div>

								<div class="form-group">
									<button type="submit" class="btn btn-secondary">{{ __('Update') }}</button>
								</div>
							</form>

						</div>
					</div>
				</div>
			</div>

		</div>

	</div>

</div>

@endsection