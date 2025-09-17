@extends('adminlte::page')

@section('title', 'Sales List')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sales List</h3>
                    <div class="card-tools">
                        <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> New Sale
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total Amount</th>
                                <th>Paid</th>
                                <th>Due</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                            <tr>
                                <td>{{ $sale->invoice_no }}</td>
                                <td>{{ $sale->customer->name }}</td>
                                <td>{{ $sale->sale_date->format('d M Y') }}</td>
                                <td>${{ number_format($sale->total_amount, 2) }}</td>
                                <td>${{ number_format($sale->paid_amount, 2) }}</td>
                                <td>${{ number_format($sale->due_amount, 2) }}</td>
                                <td>
                                    <a href="{{ route('sales.pdf', $sale->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-download"></i> PDF
                                    </a>
                                    <a href="{{ route('sales.print', $sale->id) }}" class="btn btn-sm btn-secondary" target="_blank">
                                        <i class="fas fa-print"></i> Print
                                    </a>
                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection