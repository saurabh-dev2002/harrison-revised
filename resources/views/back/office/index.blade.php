@extends('master.back')

@section('content')

<!-- Start of Main Content -->
<div class="container-fluid">

	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Manage offices') }}</b></h3>
                <a class="btn btn-primary btn-sm" href="{{route('back.office.create')}}"><i class="fas fa-plus"></i> {{ __('Add') }}</a>
            </div>
        </div>
    </div>

    <!-- DataTales -->
	<div class="card shadow mb-4">
		<div class="card-body">
			@include('alerts.alerts')
			<div class="gd-responsive-table">
				<table class="table table-bordered table-striped" id="admin-table" width="100%" cellspacing="0">

					<thead>
						<tr>
							<th>{{ __('#') }}</th>
							<th>{{ __('Title') }}</th>
							<th>{{ __('Address') }}</th>
							<th>{{ __('Phone') }}</th>
							<th>{{ __('Email') }}</th>
							<th>{{ __('Status') }}</th>
                            <th>{{ __('Home Page') }}</th>
							<th>{{ __('Action') }}</th>
						</tr>
					</thead>

					<tbody>
                        @foreach($offices as $office)
                        <tr>
                            <td>
                                {{ $loop->index + 1 }}
                            </td>

                            <td>
                                {{ $office->title }}
                            </td>

                            <td>
                                {{ $office->address }}
                            </td>

                            <td>
                                {{ $office->phone }}
                            </td>

                            <td>
                                {{ $office->email }}
                            </td>

                            <td>
                                @if($office->status == 1)
                                    <span class="badge badge-success">Publish</span>
                                @else
                                    <span class="badge badge-danger">Draft</span>
                                @endif
                            </td>

                            <td>
                                @if($office->is_featured == '1')
                                    <span class="badge badge-success">Active</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-list">
                                    <a class="btn btn-secondary btn-sm "
                                        href="{{ route('back.office.edit',$office->id) }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a class="btn btn-danger btn-sm " data-toggle="modal"
                                        data-target="#confirm-delete" href="javascript:;"
                                        data-href="{{ route('back.office.destroy', $office->id) }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>

                        </tr>
                        @endforeach
					</tbody>

				</table>
			</div>
		</div>
	</div>

</div>

{{-- DELETE MODAL --}}

  <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="confirm-deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

		<!-- Modal Header -->
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">{{ __('Confirm Delete?') }}</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
		</div>

		<!-- Modal Body -->
        <div class="modal-body">
			{{ __('You are going to delete this Ticket. All contents related with this ticket will be lost.') }} {{ __('Do you want to delete it?') }}
		</div>

		<!-- Modal footer -->
        <div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
			<form action="" class="d-inline btn-ok" method="POST">

                @csrf

                @method('DELETE')

                <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>

			</form>
		</div>

      </div>
    </div>
  </div>

{{-- DELETE MODAL ENDS --}}

@endsection