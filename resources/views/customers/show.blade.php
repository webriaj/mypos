@extends('adminlte::page')
@section('title','Customer Details')
@section('content_header')
<h1>Customer Details</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <p><strong>Customer Code:</strong> {{ $customer->customer_code }}</p>
        <p><strong>Name:</strong> {{ $customer->name }}</p>
        <p><strong>Address:</strong> {{ $customer->address }}</p>
        <p><strong>Phone:</strong> {{ $customer->phone }}</p>
        <p><strong>Email:</strong> {{ $customer->email }}</p>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@stop
