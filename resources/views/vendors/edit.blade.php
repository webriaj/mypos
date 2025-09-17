@extends('adminlte::page')
@section('title','Edit Vendor')
@section('content_header')
<h1>Edit Vendor</h1>
@stop

@section('content')
<form action="{{ route('vendors.update', $vendor) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $vendor->name) }}">
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ old('address', $vendor->address) }}</textarea>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $vendor->phone) }}">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $vendor->email) }}">
    </div>
    <button type="submit" class="btn btn-primary">Update Vendor</button>
</form>
@stop
