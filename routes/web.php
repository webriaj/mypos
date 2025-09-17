<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreInfoController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BrandCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/dashboard/data', [DashboardController::class, 'data'])
    ->middleware(['auth'])
    ->name('dashboard.data');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/store-info', [StoreInfoController::class, 'index'])->name('store.info');
    Route::post('/store-info', [StoreInfoController::class, 'update'])->name('store.info.update');
});
Route::get('/invoice/{saleId}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::prefix('vendors')->group(function () {
    Route::get('/', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('/create', [VendorController::class, 'create'])->name('vendors.create');
    Route::post('/store', [VendorController::class, 'store'])->name('vendors.store');
    Route::get('/{vendor}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
    Route::put('/{vendor}', [VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    Route::get('/{vendor}', [VendorController::class, 'show'])->name('vendors.show');
});
Route::prefix('customers')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/store', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/{customer}', [CustomerController::class, 'show'])->name('customers.show');
});

Route::prefix('settings')->group(function () {
    Route::get('brand-category', [BrandCategoryController::class, 'index'])->name('settings.brand-category');

    // Brand
    Route::post('brand-store', [BrandCategoryController::class, 'storeBrand'])->name('brand.store');
    Route::put('brand-update/{brand}', [BrandCategoryController::class, 'updateBrand'])->name('brand.update');
    Route::delete('brand-delete/{brand}', [BrandCategoryController::class, 'destroyBrand'])->name('brand.destroy');

    // Category
    Route::post('category-store', [BrandCategoryController::class, 'storeCategory'])->name('category.store');
    Route::put('category-update/{category}', [BrandCategoryController::class, 'updateCategory'])->name('category.update');
    Route::delete('category-delete/{category}', [BrandCategoryController::class, 'destroyCategory'])->name('category.destroy');
});
Route::prefix('products')->group(function() {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    Route::post('store', [ProductController::class, 'store'])->name('products.store');
    Route::put('update/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('delete/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Excel
    Route::get('export', [ProductController::class, 'exportExcel'])->name('products.export');
    Route::post('import', [ProductController::class, 'importExcel'])->name('products.import');
});
// routes/web.php
Route::prefix('purchase')->middleware(['auth'])->group(function() {
    Route::get('/', [PurchaseController::class, 'index'])->name('purchase.index');
    Route::get('/create', [PurchaseController::class, 'create'])->name('purchase.create');
    Route::post('/store', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/pdf/{id}', [PurchaseController::class, 'generatePdf'])->name('purchase.pdf');
    Route::delete('/delete/{id}', [PurchaseController::class, 'destroy'])->name('purchase.destroy');
    // Route::get('/vendor/{id}', [PurchaseController::class, 'vendorInfo']); // AJAX
    Route::get('/product/{id}', [PurchaseController::class, 'productInfo']); // AJAX
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
Route::get('/purchases/{purchase}/pdf', [PurchaseController::class, 'pdf'])->name('purchases.pdf');
});
Route::get('/purchase/vendor/{id}', [PurchaseController::class, 'vendorInfo'])->name('purchase.vendor');
Route::resource('sales', SaleController::class);
Route::get('sales/{id}/pdf', [SaleController::class, 'generatePdf'])->name('sales.pdf');
Route::get('sales/{id}/print', [SaleController::class, 'printInvoice'])->name('sales.print');
Route::get('sales/customer/{id}', [SaleController::class, 'customerInfo'])->name('sales.customer.info');
Route::get('sales/product/{id}', [SaleController::class, 'productInfo'])->name('sales.product.info');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

require __DIR__.'/auth.php';
