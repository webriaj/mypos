@extends('adminlte::page')
@section('title','Vendors')
@section('content_header')
<h1>Vendors</h1>
@stop

@section('content')
<a href="{{ route('vendors.create') }}" class="btn btn-primary mb-3">Add Vendor</a>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Vendor Code</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vendors as $vendor)
        <tr>
            <td>{{ $vendor->vendor_code }}</td>
            <td>{{ $vendor->name }}</td>
            <td>{{ $vendor->phone }}</td>
            <td>{{ $vendor->email }}</td>
            <td>
                <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Delete this vendor?')" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $vendors->links() }}
@stop
