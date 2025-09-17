@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid pt-3">
    <!-- Date Picker -->
    <div class="row mb-3">
        <div class="col-md-3">
            <input type="date" id="dashboardDate" class="form-control" value="{{ date('Y-m-d') }}">
        </div>
    </div>

    <!-- Row 1: Summary Cards -->
    <div class="row">
        <div class="col-md-2">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Sale</h5>
                    <p class="card-text" id="totalSale">BDT 0</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Purchase</h5>
                    <p class="card-text" id="totalPurchase">BDT 0</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text" id="totalOrders">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Due Sale</h5>
                    <p class="card-text" id="dueSale">BDT 0</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Top Selling Product</h5>
                    <p class="card-text" id="topProduct">N/A</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Low Stock Products -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5>Low Stock Products (Qty < 10)</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="lowStockTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Filled dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Last 5 Invoices -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5>Last 5 Invoices</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover" id="lastInvoicesTable">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Filled dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Quick Actions -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-around">
                    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-lg">Add Sale</a>
                    <a href="{{ route('purchases.create') }}" class="btn btn-success btn-lg">Add Purchase</a>
                    <a href="{{ route('customers.create') }}" class="btn btn-info btn-lg">Add Customer</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded');
    
    // Initialize date picker with today's date
    const datePicker = document.getElementById('dashboardDate');
    console.log('Date picker element:', datePicker);
    
    if (datePicker) {
        // Set today's date if not already set
        if (!datePicker.value) {
            datePicker.value = new Date().toISOString().split('T')[0];
        }
        
        datePicker.addEventListener('change', function() {
            let selectedDate = this.value;
            console.log('Date changed to:', selectedDate);
            fetchDashboardData(selectedDate);
        });
        
        // Load initial data
        console.log('Loading initial data for date:', datePicker.value);
        fetchDashboardData(datePicker.value);
    } else {
        console.error('Date picker element not found!');
    }
});

function fetchDashboardData(date) {
    console.log('Fetching data for date:', date);
    
    // Show loading state
    showLoadingState();
    
    fetch(`/dashboard/data?date=${date}`)
    .then(res => {
        console.log('Response status:', res.status);
        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }
        return res.json();
    })
    .then(data => {
        console.log('Received data:', data);
        
        // Update summary cards
        updateSummaryCards(data);
        
        // Update tables
        updateLowStockTable(data.lowStock);
        updateInvoicesTable(data.lastInvoices);
    })
    .catch(error => {
        console.error('Error fetching dashboard data:', error);
        showErrorState();
    });
}

function updateSummaryCards(data) {
    const elements = {
        'totalSale': `BDT ${formatCurrency(data.totalSale)}`,
        'totalPurchase': `BDT ${formatCurrency(data.totalPurchase)}`,
        'totalOrders': data.totalOrders,
        'dueSale': `BDT ${formatCurrency(data.dueSale)}`,
        'topProduct': data.topProduct
    };
    
    Object.keys(elements).forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = elements[id];
        } else {
            console.error(`Element with id '${id}' not found`);
        }
    });
}

function formatCurrency(amount) {
    try {
        return parseFloat(amount).toLocaleString('en-BD', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    } catch (error) {
        console.error('Error formatting currency:', error);
        return amount;
    }
}

function updateLowStockTable(lowStock) {
    let tbody = document.querySelector('#lowStockTable tbody');
    if (!tbody) {
        console.error('Low stock table tbody not found');
        return;
    }
    
    tbody.innerHTML = '';
    
    if (lowStock && lowStock.length > 0) {
        lowStock.forEach(product => {
            tbody.innerHTML += `
                <tr>
                    <td>${product.name || 'Unknown Product'}</td>
                    <td>${product.qty || 0}</td>
                </tr>
            `;
        });
    } else {
        tbody.innerHTML = `
            <tr>
                <td colspan="2" class="text-center text-muted">No low stock products</td>
            </tr>
        `;
    }
}

function updateInvoicesTable(invoices) {
    let tbody = document.querySelector('#lastInvoicesTable tbody');
    if (!tbody) {
        console.error('Invoices table tbody not found');
        return;
    }
    
    tbody.innerHTML = '';
    
    if (invoices && invoices.length > 0) {
        invoices.forEach(invoice => {
            tbody.innerHTML += `
                <tr>
                    <td>${invoice.invoice_no || 'N/A'}</td>
                    <td>${invoice.date || 'N/A'}</td>
                    <td>${invoice.customer || 'Walk-in Customer'}</td>
                    <td>BDT ${formatCurrency(invoice.total)}</td>
                    <td>
                        <span class="badge ${getStatusBadgeClass(invoice.status)}">
                            ${invoice.status || 'Unknown'}
                        </span>
                    </td>
                </tr>
            `;
        });
    } else {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted">No invoices found</td>
            </tr>
        `;
    }
}

function getStatusBadgeClass(status) {
    if (!status) return 'bg-secondary';
    
    switch(status.toLowerCase()) {
        case 'paid': return 'bg-success';
        case 'partial': return 'bg-warning';
        case 'unpaid': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

function showLoadingState() {
    const elements = [
        'totalSale', 'totalPurchase', 'totalOrders', 'dueSale', 'topProduct'
    ];
    
    elements.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        }
    });
}

function showErrorState() {
    const elements = [
        'totalSale', 'totalPurchase', 'totalOrders', 'dueSale', 'topProduct'
    ];
    
    elements.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = 'Error loading data';
        }
    });
    
    // Clear tables
    const lowStockTbody = document.querySelector('#lowStockTable tbody');
    const invoicesTbody = document.querySelector('#lastInvoicesTable tbody');
    
    if (lowStockTbody) {
        lowStockTbody.innerHTML = `
            <tr><td colspan="2" class="text-center text-muted">Error loading data</td></tr>
        `;
    }
    
    if (invoicesTbody) {
        invoicesTbody.innerHTML = `
            <tr><td colspan="5" class="text-center text-muted">Error loading data</td></tr>
        `;
    }
}
</script>
@endpush