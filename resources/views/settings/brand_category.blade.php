@extends('adminlte::page')

@section('title', 'Brand & Category Settings')

@section('content')
<div class="row py-5">
    <div class="col-md-6">
        <!-- Brand Form -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Add Brand</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('brand.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="brand_name">Brand Name</label>
                        <input type="text" name="name" id="brand_name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter brand name" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add Brand</button>
                </form>
            </div>
        </div>

        <!-- Category Form -->
        <div class="card mt-4">
            <div class="card-header"><h3 class="card-title">Add Category</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('category.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="category_name">Category Name</label>
                        <input type="text" name="name" id="category_name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter category name" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-success">Add Category</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <!-- Brand List -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Brand List</h3></div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($brands as $brand)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $brand->name }}
                            <div>
                                <form action="{{ route('brand.destroy', $brand->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Category List -->
        <div class="card mt-4">
            <div class="card-header"><h3 class="card-title">Category List</h3></div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($categories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $category->name }}
                            <div>
                                <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
