@extends('adminlte::page')
@section('title','Edit Customer')
@section('content_header')
<h1>Edit Customer</h1>
@stop

@section('content')
<form action="{{ route('customers.update', $customer) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}">
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ old('address', $customer->address) }}</textarea>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
    </div>
    <button type="submit" class="btn btn-primary">Update Customer</button>
</form>
@stop
