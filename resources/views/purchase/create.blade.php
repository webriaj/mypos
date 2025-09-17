@extends('adminlte::page')

@section('title', 'New Purchase')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- LEFT: Vendor + Product Cards -->
        <div class="col-md-5">
            <!-- Vendor Selection -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Vendor Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Select Vendor <span class="text-danger">*</span></label>
                        <select id="vendorSelect" class="form-control select2">
                            <option value="">-- Select Vendor --</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}"
                                        data-code="{{ $vendor->vendor_code }}"
                                        data-address="{{ $vendor->address }}"
                                        data-email="{{ $vendor->email }}"
                                        data-contact="{{ $vendor->phone }}">
                                    {{ $vendor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Vendor Code</label>
                                <input type="text" id="vendorCode" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" id="vendorAddress" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" id="vendorEmail" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Contact</label>
                                <input type="text" id="vendorContact" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Cards -->
            <div class="card card-info mt-4">
                <div class="card-header">
                    <h3 class="card-title">Select Products</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 200px;">
                            <input type="text" id="productSearch" class="form-control float-right" placeholder="Search products...">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="productCards">
                        @forelse($products as $product)
                            <div class="col-12 col-sm-6 col-md-12 mb-3 product-item">
                                <div class="card product-card clickable-card border-left-primary"
                                     data-id="{{ $product->id }}"
                                     data-name="{{ $product->name }}"
                                     data-spec="{{ $product->size ?? 'N/A' }}"
                                     data-unit="{{ $product->unit }}"
                                     data-buying-price="{{ $product->buying_price }}"
                                     data-selling-price="{{ $product->selling_price }}"
                                     data-stock="{{ $product->stock_qty }}"
                                     style="cursor: pointer; transition: all 0.2s; border-left: 4px solid #007bff;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h5 class="card-title mb-1">{{ $product->name }}</h5>
                                                <p class="card-text text-muted small mb-1">
                                                    <i class="fas fa-ruler"></i> {{ $product->size ?? 'N/A' }} |
                                                    <i class="fas fa-weight-hanging"></i> {{ $product->unit }}
                                                </p>
                                                <p class="mb-1">
                                                    <span class="badge bg-success">Stock: {{ $product->stock_qty }}</span>
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-muted small">Buying</div>
                                                <div class="h5 mb-0">${{ number_format($product->buying_price, 2) }}</div>
                                                <div class="text-muted small">Selling</div>
                                                <div class="h6 mb-0 text-danger">${{ number_format($product->selling_price, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning">No products available</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: Invoice Preview -->
        <div class="col-md-7">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Purchase Invoice Preview</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="invoiceTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="40%">Product</th>
                                    <th width="15%">Qty</th>
                                    <th width="20%">Unit Price</th>
                                    <th width="20%">Subtotal</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">TOTAL AMOUNT:</td>
                                    <td id="totalAmount" class="fw-bold text-success">$0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <button id="submitPurchase" class="btn btn-primary btn-lg w-100 mt-3">
                        <i class="fas fa-shopping-cart"></i> Complete Purchase & Generate PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Form for Submission -->
<form id="purchaseForm" method="POST" action="{{ route('purchases.store') }}" style="display: none;">
    @csrf
    <input type="hidden" name="vendor_id" id="selectedVendorId">
    <input type="hidden" name="items" id="itemsJson">
</form>
@endsection

@push('css')
<style>
    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-left-color: #0056b3;
    }
    .clickable-card {
        transition: all 0.2s ease;
    }
    .table td input {
        width: 100%;
        padding: 0.25rem;
    }
</style>
@endpush

@push('js')
<script>
$(document).ready(function() {
    let invoiceItems = [];

    // Vendor selection
    $('#vendorSelect').change(function() {
        let selected = $(this).find(':selected');
        let id = $(this).val();

        if (id) {
            $('#selectedVendorId').val(id);
            $('#vendorCode').val(selected.data('code') || '');
            $('#vendorAddress').val(selected.data('address') || '');
            $('#vendorEmail').val(selected.data('email') || '');
            $('#vendorContact').val(selected.data('contact') || '');
        } else {
            $('#selectedVendorId').val('');
            $('#vendorCode').val('');
            $('#vendorAddress').val('');
            $('#vendorEmail').val('');
            $('#vendorContact').val('');
        }
    });

    // Handle product card clicks - FIXED DUPLICATE ISSUE
    $(document).on('click', '.product-card', function() {
        let $card = $(this);
        let productId = $card.data('id');
        let productName = $card.data('name');
        let productSpec = $card.data('spec');
        let productUnit = $card.data('unit');
        let buyingPrice = parseFloat($card.data('buying-price')) || 0;
        let stockQty = parseInt($card.data('stock')) || 0;

        // Check if product already exists in invoiceItems
        let existingIndex = -1;
        
        for (let i = 0; i < invoiceItems.length; i++) {
            if (invoiceItems[i].product_id == productId) {
                existingIndex = i;
                break;
            }
        }
        
        if (existingIndex !== -1) {
            // Product exists - increment quantity
            invoiceItems[existingIndex].quantity += 1;
            invoiceItems[existingIndex].subtotal = invoiceItems[existingIndex].quantity * invoiceItems[existingIndex].unit_price;
        } else {
            // Product doesn't exist - add new item
            invoiceItems.push({
                product_id: productId,
                name: productName,
                spec: productSpec,
                unit: productUnit,
                quantity: 1,
                unit_price: buyingPrice,
                subtotal: buyingPrice
            });
        }

        renderInvoice();
        $('#itemsJson').val(JSON.stringify(invoiceItems));
    });

    // Render invoice table
    function renderInvoice() {
        let tbody = '';
        let total = 0;

        invoiceItems.forEach((item, index) => {
            total += item.subtotal;
            
            tbody += `
                <tr>
                    <td>
                        <strong>${item.name}</strong><br>
                        <small class="text-muted">${item.spec} | ${item.unit}</small>
                    </td>
                    <td>
                        <input type="number" min="1" value="${item.quantity}" 
                               class="form-control form-control-sm qty-input" 
                               data-index="${index}" style="width: 80px;">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" value="${item.unit_price.toFixed(2)}" 
                               class="form-control form-control-sm price-input" 
                               data-index="${index}" style="width: 100px;">
                    </td>
                    <td class="fw-bold">$${item.subtotal.toFixed(2)}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-item" data-index="${index}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        $('#invoiceTable tbody').html(tbody);
        $('#totalAmount').text('$' + total.toFixed(2));
    }

    // Qty input change
    $(document).on('input', '.qty-input', function() {
        let index = $(this).data('index');
        let qty = parseInt($(this).val()) || 1;
        
        if (qty < 1) qty = 1;
        $(this).val(qty);
        
        invoiceItems[index].quantity = qty;
        invoiceItems[index].subtotal = qty * invoiceItems[index].unit_price;
        
        renderInvoice();
        $('#itemsJson').val(JSON.stringify(invoiceItems));
    });

    // Price input change
    $(document).on('input', '.price-input', function() {
        let index = $(this).data('index');
        let price = parseFloat($(this).val()) || 0;
        
        if (price < 0) price = 0;
        $(this).val(price.toFixed(2));
        
        invoiceItems[index].unit_price = price;
        invoiceItems[index].subtotal = invoiceItems[index].quantity * price;
        
        renderInvoice();
        $('#itemsJson').val(JSON.stringify(invoiceItems));
    });

    // Remove item
    $(document).on('click', '.remove-item', function() {
        let index = $(this).data('index');
        invoiceItems.splice(index, 1);
        renderInvoice();
        $('#itemsJson').val(JSON.stringify(invoiceItems));
    });

    // Submit purchase
    $('#submitPurchase').click(function() {
        if (!$('#selectedVendorId').val()) {
            alert('Please select a vendor.');
            return;
        }

        if (invoiceItems.length === 0) {
            alert('Please add at least one product.');
            return;
        }

        // Submit via AJAX to save the purchase first
        $.ajax({
            url: "{{ route('purchases.store') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                vendor_id: $('#selectedVendorId').val(),
                items: invoiceItems
            },
            success: function(response) {
                if (response.success) {
                    // Redirect to PDF download after successful save
                    window.location.href = "{{ url('purchases') }}/" + response.purchase_id + "/pdf";
                } else {
                    alert('Error saving purchase: ' + response.message);
                }
            },
            error: function(xhr) {
                let errorMsg = 'Something went wrong';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                }
                alert('Error: ' + errorMsg);
            }
        });
    });
});
</script>
@endpush