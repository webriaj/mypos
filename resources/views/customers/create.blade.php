@extends('adminlte::page')
@section('title','Add Customer')
@section('content_header')
<h1>Add Customer</h1>
@stop

@section('content')
<form action="{{ route('customers.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
    </div>
    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ old('address') }}</textarea>
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
    </div>
    <button type="submit" class="btn btn-success">Add Customer</button>
</form>
@stop
