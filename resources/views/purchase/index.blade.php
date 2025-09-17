@extends('adminlte::page')
@section('content')
<h4>All Purchases</h4>
<a href="{{ route('purchase.create') }}" class="btn btn-primary">New Purchase</a>
<table class="table table-bordered mt-2">
    <thead>
        <tr>
            <th>ID</th>
            <th>Vendor</th>
            <th>Date</th>
            <th>Total Amount</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($purchases as $purchase)
        <tr>
            <td>{{ $purchase->id }}</td>
            <td>{{ $purchase->vendor->name }}</td>
            <td>{{ $purchase->purchase_date }}</td>
            <td>{{ $purchase->total_amount }}</td>
            <td>
                <a href="{{ route('purchase.pdf', $purchase->id) }}" class="btn btn-success btn-sm">PDF</a>
                <form action="{{ route('purchase.destroy', $purchase->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this purchase?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $purchases->links() }}
@endsection
