@extends('master.back')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class="mb-0 bc-title"><b>{{ __('Add Gallery Images') }}</b> </h3>
                <div class="right">
                    <a href="{{route('back.gallery.images.create')}}"
                        class="btn btn-info btn-sm d-inline-block">{{__('Add New')}}</a>
                    <form class="d-inline-block" action="{{route('back.bulk.delete')}}" method="get">
                        <input type="hidden" value="" name="ids[]" id="bulk_delete">
                        <input type="hidden" value="gallery_images" name="table">
                        <button class="btn btn-danger btn-sm">{{__('Bulk Delete')}}</button>
                    </form>
                </div>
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
                            <th> <input type="checkbox" data-target="product-bulk-delete"
                                    class="form-control bulk_all_delete"> </th>
                            <th width="30%">{{ __('Title') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Sort Order') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($images as $image)
                        <tr id="product-bulk-delete">
                            <td><input type="checkbox" class="bulk-item" value="{{$image->id}}"></td>
                            <td>
                                {{ $image->title }}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button
                                        class="btn btn-{{  $image->status == 1 ? 'success' : 'danger'  }} btn-sm  dropdown-toggle"
                                        type="button" id="dropdownMenuButton" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        {{  $image->status == 1 ? __('Publish') : __('Unpublish')  }}
                                    </button>
                                    <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item"
                                            href="{{ route('back.gallery.images.status',[$image->id,1]) }}">{{ __('Publish') }}</a>
                                        <a class="dropdown-item"
                                            href="{{ route('back.gallery.images.status',[$image->id,0]) }}">{{ __('Unpublish') }}</a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ $image->sort_order }}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-secondary btn-sm  dropdown-toggle" type="button"
                                        id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        {{  __('Options') }}
                                    </button>
                                    <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item"
                                            href="{{ route('back.gallery.images.edit',$image->id) }}"><i
                                                class="fas fa-angle-double-right"></i> {{ __('Edit') }}</a>

                                        @if($image->status == 1)
                                        <a class="dropdown-item" target="_blank" href="#"><i
                                                class="fas fa-angle-double-right"></i> {{ __('View') }}</a>
                                        @endif
                                        <a class="dropdown-item" data-toggle="modal" data-target="#confirm-delete"
                                            href="javascript:;"
                                            data-href="{{ route('back.gallery.images.delete',$image->id) }}"><i
                                                class="fas fa-angle-double-right"></i> {{ __('Delete') }}</a>
                                    </div>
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

<!-- End of Main Content -->

{{-- DELETE MODAL --}}

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="confirm-deleteModalLabel"
    aria-hidden="true">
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
                {{ __('You are going to delete this item. All contents related with this item will be lost.') }}
                {{ __('Do you want to delete it?') }}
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