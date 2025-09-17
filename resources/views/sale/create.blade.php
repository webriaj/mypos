@extends('adminlte::page')

@section('title', 'New Sale')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- LEFT: Customer + Product Cards -->
        <div class="col-md-5">
            <!-- Customer Selection -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Customer Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Select Customer <span class="text-danger">*</span></label>
                        <select id="customerSelect" class="form-control select2">
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                        data-address="{{ $customer->address }}"
                                        data-phone="{{ $customer->phone }}"
                                        data-email="{{ $customer->email }}">
                                    {{ $customer->name }} ({{ $customer->customer_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" id="customerAddress" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" id="customerPhone" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" id="customerEmail" class="form-control" readonly>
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
                                                <div class="text-muted small">Selling Price</div>
                                                <div class="h5 mb-0 text-danger">${{ number_format($product->selling_price, 2) }}</div>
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
                    <h3 class="card-title">Sale Invoice Preview</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Discount</label>
                                <input type="number" id="discount" class="form-control" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Paid Amount <span class="text-danger">*</span></label>
                                <input type="number" id="paidAmount" class="form-control" value="0" min="0" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Notes</label>
                                <textarea id="saleNotes" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="invoiceTable">
                            <thead class="table-light">
    <tr>
        <th width="30%">Product</th>
        <th width="10%">Qty</th>
        <th width="15%">Unit Price</th>
        <th width="15%">Discount %</th>
        <th width="20%">Subtotal</th>
        <th width="10%">Action</th>
    </tr>
</thead>

                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                    <td id="subtotalAmount" class="fw-bold">$0.00</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Discount:</td>
                                    <td id="discountAmount" class="fw-bold text-danger">$0.00</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">TOTAL AMOUNT:</td>
                                    <td id="totalAmount" class="fw-bold text-success">$0.00</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Paid Amount:</td>
                                    <td id="paidDisplay" class="fw-bold">$0.00</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Due Amount:</td>
                                    <td id="dueAmount" class="fw-bold text-warning">$0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <button id="submitSale" class="btn btn-primary btn-lg w-100 mt-3">
                        <i class="fas fa-cash-register"></i> Complete Sale & Generate Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Form for Submission -->
<form id="saleForm" method="POST" action="{{ route('sales.store') }}" style="display: none;">
    @csrf
    <input type="hidden" name="customer_id" id="selectedCustomerId">
    <input type="hidden" name="discount" id="discountValue">
    <input type="hidden" name="paid_amount" id="paidAmountValue">
    <input type="hidden" name="notes" id="notesValue">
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

    // Customer selection
    $('#customerSelect').change(function() {
        let selected = $(this).find(':selected');
        let id = $(this).val();

        if (id) {
            $('#selectedCustomerId').val(id);
            $('#customerAddress').val(selected.data('address') || '');
            $('#customerPhone').val(selected.data('phone') || '');
            $('#customerEmail').val(selected.data('email') || '');
        } else {
            $('#selectedCustomerId').val('');
            $('#customerAddress').val('');
            $('#customerPhone').val('');
            $('#customerEmail').val('');
        }
    });

    // Handle product card clicks
    $(document).on('click', '.product-card', function() {
        let $card = $(this);
        let productId = $card.data('id');
        let productName = $card.data('name');
        let productSpec = $card.data('spec');
        let productUnit = $card.data('unit');
        let sellingPrice = parseFloat($card.data('selling-price')) || 0;
        let stockQty = parseInt($card.data('stock')) || 0;

        // Check if product already exists
        let existingIndex = -1;
        for (let i = 0; i < invoiceItems.length; i++) {
            if (invoiceItems[i].product_id == productId) {
                existingIndex = i;
                break;
            }
        }
        
        if (existingIndex !== -1) {
            // Check stock availability
            if (invoiceItems[existingIndex].quantity + 1 > stockQty) {
                alert('Cannot add more than available stock');
                return;
            }
            
            invoiceItems[existingIndex].quantity += 1;
            invoiceItems[existingIndex].subtotal = invoiceItems[existingIndex].quantity * invoiceItems[existingIndex].unit_price;
        } else {
            // Check stock availability
            if (1 > stockQty) {
                alert('Insufficient stock');
                return;
            }
            
            // Add new item
            invoiceItems.push({
                product_id: productId,
                name: productName,
                spec: productSpec,
                unit: productUnit,
                quantity: 1,
                unit_price: sellingPrice,
                discount: 0,
                subtotal: sellingPrice
            });
        }

        renderInvoice();
        $('#itemsJson').val(JSON.stringify(invoiceItems));
    });

    // Render invoice table
    function renderInvoice() {
        let tbody = '';
        let subtotal = 0;

        invoiceItems.forEach((item, index) => {
            let discountedSubtotal = item.quantity * item.unit_price * (1 - (item.discount / 100));
    item.subtotal = discountedSubtotal;

    subtotal += item.subtotal;
            tbody += `
                <tr>
                    <td>
                        <strong>${item.name}</strong><br>
                        <small class="text-muted">${item.spec} | ${item.unit}</small>
                    </td>
                    <td>
                        <input type="number" min="1" value="${item.quantity}" 
                            class="form-control form-control-sm qty-input" 
                            data-index="${index}" style="width: 70px;">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" value="${item.unit_price.toFixed(2)}" 
                            class="form-control form-control-sm price-input" 
                            data-index="${index}" style="width: 90px;">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" max="100" value="${item.discount}" 
                            class="form-control form-control-sm discount-input" 
                            data-index="${index}" style="width: 80px;">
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
        
        // Calculate totals
        let discount = parseFloat($('#discount').val()) || 0;
        let paid = parseFloat($('#paidAmount').val()) || 0;
        let total = subtotal - discount;
        let due = Math.max(0, total - paid);
        
        $('#subtotalAmount').text('$' + subtotal.toFixed(2));
        $('#discountAmount').text('$' + discount.toFixed(2));
        $('#totalAmount').text('$' + total.toFixed(2));
        $('#paidDisplay').text('$' + paid.toFixed(2));
        $('#dueAmount').text('$' + due.toFixed(2));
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
    // Per-item discount input change
$(document).on('input', '.discount-input', function() {
    let index = $(this).data('index');
    let discount = parseFloat($(this).val()) || 0;

    if (discount < 0) discount = 0;
    if (discount > 100) discount = 100;

    invoiceItems[index].discount = discount;
    invoiceItems[index].subtotal = invoiceItems[index].quantity * invoiceItems[index].unit_price * (1 - discount / 100);

    renderInvoice();
    $('#itemsJson').val(JSON.stringify(invoiceItems));
});

    // Discount and paid amount changes
    $('#discount, #paidAmount').on('input', function() {
        renderInvoice();
        $('#discountValue').val($('#discount').val());
        $('#paidAmountValue').val($('#paidAmount').val());
    });

    // Notes change
    $('#saleNotes').on('input', function() {
        $('#notesValue').val($(this).val());
    });

    // Remove item
    $(document).on('click', '.remove-item', function() {
        let index = $(this).data('index');
        invoiceItems.splice(index, 1);
        renderInvoice();
        $('#itemsJson').val(JSON.stringify(invoiceItems));
    });

    // Submit sale
    $('#submitSale').click(function() {
        if (!$('#selectedCustomerId').val()) {
            alert('Please select a customer.');
            return;
        }

        if (invoiceItems.length === 0) {
            alert('Please add at least one product.');
            return;
        }

        let paid = parseFloat($('#paidAmount').val()) || 0;
        if (paid < 0) {
            alert('Paid amount cannot be negative.');
            return;
        }

        // Submit via AJAX to save the sale
        $.ajax({
            url: "{{ route('sales.store') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                customer_id: $('#selectedCustomerId').val(),
                discount: $('#discount').val(),
                paid_amount: $('#paidAmount').val(),
                notes: $('#saleNotes').val(),
                items: invoiceItems
            },
            success: function(response) {
                if (response.success) {
                    // Redirect to PDF download after successful save
                    window.location.href = "{{ url('sales') }}/" + response.sale_id + "/print";
                } else {
                    alert('Error saving sale: ' + response.message);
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