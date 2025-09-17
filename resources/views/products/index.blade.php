@extends('adminlte::page')

@section('title', 'Products')

@section('content')
<div class="row pt-3">
    <div class="col-md-12">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-2">
            <h3>Products</h3>
            <div>
                <button class="btn btn-primary" data-toggle="modal" data-target="#addProductModal">Add Product</button>
                <a href="{{ route('products.export') }}" class="btn btn-success">Download Excel Template</a>
                <button class="btn btn-info" data-toggle="modal" data-target="#importProductModal">Upload Excel</button>
            </div>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Name</th>
                    <th>Size</th>
                    <th>Unit</th>
                    <th>Barcode</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Buying Price</th>
                    <th>Selling Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->product_id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->size }}</td>
                    <td>{{ $product->unit }}</td>
                    <td>{{ $product->barcode }}</td>
                    <td>{{ $product->brand?->name }}</td>
                    <td>{{ $product->category?->name }}</td>
                    <td>{{ $product->buying_price }}</td>
                    <td>{{ $product->selling_price }}</td>
                    <td>{{ $product->stock_qty }}</td>
                    <td>
                        <!-- Edit/Delete buttons -->
                        <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editProductModal{{ $product->id }}">Edit</button>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                            @csrf @method('delete')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <form method="POST" action="{{ route('products.update', $product->id) }}">
                            @csrf @method('put')
                            <div class="modal-content">
                                <div class="modal-header"><h5>Edit Product</h5></div>
                                <div class="modal-body">
                                    <div class="form-group"><label>Product ID</label>
                                        <input type="text" name="product_id" class="form-control" value="{{ $product->product_id }}" required></div>
                                    <div class="form-group"><label>Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required></div>
                                    <div class="form-group"><label>Size</label>
                                        <input type="text" name="size" class="form-control" value="{{ $product->size }}"></div>
                                    <div class="form-group"><label>Unit</label>
                                        <input type="text" name="unit" class="form-control" value="{{ $product->unit }}"></div>
                                    <div class="form-group"><label>Barcode</label>
                                        <input type="text" name="barcode" class="form-control" value="{{ $product->barcode }}"></div>
                                    <div class="form-group"><label>Brand</label>
                                        <select name="brand_id" class="form-control">
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                            @endforeach
                                        </select></div>
                                    <div class="form-group"><label>Category</label>
                                        <select name="category_id" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select></div>
                                    <div class="form-group"><label>Buying Price</label>
                                        <input type="number" name="buying_price" class="form-control" value="{{ $product->buying_price }}"></div>
                                    <div class="form-group"><label>Selling Price</label>
                                        <input type="number" name="selling_price" class="form-control" value="{{ $product->selling_price }}"></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Add Product</h5></div>
                <div class="modal-body">
                    <div class="form-group"><label>Product ID</label>
                        <input type="text" name="product_id" class="form-control" required></div>
                    <div class="form-group"><label>Name</label>
                        <input type="text" name="name" class="form-control" required></div>
                    <div class="form-group"><label>Size</label>
                        <input type="text" name="size" class="form-control"></div>
                    <div class="form-group"><label>Unit</label>
                        <input type="text" name="unit" class="form-control"></div>
                    <div class="form-group"><label>Barcode</label>
                        <input type="text" name="barcode" class="form-control"></div>
                    <div class="form-group"><label>Brand</label>
                        <select name="brand_id" class="form-control">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select></div>
                    <div class="form-group"><label>Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select></div>
                    <div class="form-group"><label>Buying Price</label>
                        <input type="number" name="buying_price" class="form-control"></div>
                    <div class="form-group"><label>Selling Price</label>
                        <input type="number" name="selling_price" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Add</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Import Excel Modal -->
<div class="modal fade" id="importProductModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('products.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5>Upload Excel</h5></div>
                <div class="modal-body">
                    <input type="file" name="excel_file" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info">Upload</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
