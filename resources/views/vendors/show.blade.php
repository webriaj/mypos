@extends('adminlte::page')
@section('title','Vendor Details')
@section('content_header')
<h1>Vendor Details</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <p><strong>Vendor Code:</strong> {{ $vendor->vendor_code }}</p>
        <p><strong>Name:</strong> {{ $vendor->name }}</p>
        <p><strong>Address:</strong> {{ $vendor->address }}</p>
        <p><strong>Phone:</strong> {{ $vendor->phone }}</p>
        <p><strong>Email:</strong> {{ $vendor->email }}</p>
        <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@stop
