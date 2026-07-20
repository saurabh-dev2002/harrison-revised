@extends('master.back')

@section('content')

<!-- Start of Main Content -->
<div class="container-fluid">

	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class=" mb-0 "><b>{{ __('Leads') }}</b></h3>
			</div>
        </div>
    </div>

	<!-- DataTales -->
	<div class="card shadow mb-4">
		<div class="card-body">
			@include('alerts.alerts')
			<div class="gd-responsive-table">
				<table class="table table-striped table-bordered table-responsive display nowrap" id="admin-table-dt" width="100%" cellspacing="0" style="white-space:nowrap;">

					<thead>
						<tr>
							<th style="width:50px">S. No.</th>
                            @foreach($columns as $column)
								@if($column != "id")
                                <th>{{ ucwords(str_replace('_'," ", $column)) }}</th>
								@endif
                            @endforeach
							<th>Action</th>
						</tr>
					</thead>

					<tbody>
              			@include('back.leads.table',compact('data', 'type'))
					</tbody>

				</table>
			</div>
		</div>
	</div>

</div>

</div>
<!-- End of Main Content -->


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
			{{ __('You are going to delete this Admin. All contents related with this admin will be lost.') }} {{ __('Do you want to delete it?') }}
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

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
<!-- <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css"> -->
<style>
	table.dataTable thead .sorting_asc, table.dataTable thead .sorting_desc {
    	border-bottom: 1px solid #177dff !important;
	}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<!-- <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script> -->
<script>
  $(document).ready(function() {
    var table = $('#admin-table-dt').DataTable({
		ordering: true,
		dom: 'Bfrtip',
        buttons: [
			'pageLength',
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
        ],
		lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All'],
        ],
		"columnDefs": [ {
			"targets": 10,
			"orderable": false
		} ]
		// responsive: true,
		// scrollX: true,
		
	});
	// new $.fn.dataTable.FixedHeader( table );
});
</script>
@endpush