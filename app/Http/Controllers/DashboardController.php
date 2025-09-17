<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\SaleItem;
use App\Models\Product;

class DashboardController extends Controller
{
    // Show dashboard page
    public function index() {
        return view('dashboard');
    }

    // Fetch dashboard data based on date
    public function data(Request $request) {
    $date = $request->date ?? now()->format('Y-m-d');

    // Total sale
    $totalSale = Sale::whereDate('sale_date', $date)->sum('total_amount') ?? 0;

    // Due sale
    $dueSale = Sale::whereDate('sale_date', $date)->sum('due_amount') ?? 0;

    // Total orders
    $totalOrders = Sale::whereDate('sale_date', $date)->count();

    // Total purchase
    $totalPurchase = Purchase::whereDate('purchase_date', $date)->sum('total_amount') ?? 0;

    // Top selling product
    $topProduct = SaleItem::selectRaw('product_id, SUM(quantity) as total_qty')
        ->whereHas('sale', function($q) use ($date) {
            $q->whereDate('sale_date', $date);
        })
        ->groupBy('product_id')
        ->with('product')
        ->orderByDesc('total_qty')
        ->first();
    
    $topProductName = $topProduct && $topProduct->product ? $topProduct->product->name : 'N/A';

    // Low stock products (<10)
    $lowStock = Product::where('stock_qty', '<', 10)->get(['name', 'stock_qty']);

    // Last 5 invoices (regardless of date)
    $lastInvoices = Sale::with('customer')->latest()->take(5)->get();

    return response()->json([
        'totalSale' => $totalSale,
        'dueSale' => $dueSale,
        'totalOrders' => $totalOrders,
        'totalPurchase' => $totalPurchase,
        'topProduct' => $topProductName,
        'lowStock' => $lowStock->map(function($p) {
            return ['name' => $p->name, 'qty' => $p->stock_qty];
        }),
        'lastInvoices' => $lastInvoices->map(function($i) {
            return [
                'invoice_no' => $i->invoice_no,
                'date' => $i->sale_date->format('d M Y'),
                'customer' => $i->customer ? $i->customer->name : 'Walk-in Customer',
                'total' => $i->total_amount,
                'status' => $i->due_amount == 0 ? 'Paid' : ($i->due_amount == $i->total_amount ? 'Unpaid' : 'Partial')
            ];
        })
    ]);
}

}
