@extends('master.back')

@section('content')

<!-- Start of Main Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class=" mb-0">{{ __('Order Invoice') }} </h3>
                <div>
                    <a class="btn btn-primary btn-sm" href="{{route('back.order.index')}}"><i
                            class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('back.order.print', $order->id) }}" method="get">
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label for="invoice_no">{{ __('Invoice Number') }} *</label>
                                <input type="text" class="form-control" name="invoice_no" id="invoice_no" placeholder="{{ __('Invoice Number') }}" value="{{ $invoice_no }}" required disabled>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="warehouse">{{ __('Select Warehouse') }} *</label>
                                <select name="warehouse" class="form-control" id="warehouse" required>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="transaction_mode">{{ __('Transportation Mode') }} *</label>
                                <input type="text" class="form-control" name="transaction_mode" id="transaction_mode" placeholder="{{ __('Transaction Mode') }}" required value="SELF">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="vehical">{{ __('Vehical No.') }}</label>
                                <input type="text" class="form-control" name="vehical" id="vehical" placeholder="{{ __('Vehical No.') }}">
                            </div>
                            <div class="form-group col-md-12 text-center">
                                <button class="btn btn-primary"><strong>Next</strong> &nbsp; <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection