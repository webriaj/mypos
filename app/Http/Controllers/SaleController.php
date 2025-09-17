<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StoreInfo;
use Barryvdh\DomPDF\Facade\Pdf;
use NumberFormatter;

class SaleController extends Controller
{
    // Show all sales
    public function index()
    {
        $sales = Sale::with('customer')->latest()->paginate(20);
        return view('sale.index', compact('sales'));
    }

    // Show form to create new sale
    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        $storeInfo = StoreInfo::first();
        
        return view('sale.create', compact('customers', 'products', 'storeInfo'));
    }

    // AJAX: Get customer info
    public function customerInfo($id)
    {
        $customer = Customer::find($id);
        if (!$customer) return response()->json([]);
        
        return response()->json([
            'address' => $customer->address,
            'phone' => $customer->phone,
            'email' => $customer->email,
        ]);
    }

    // AJAX: Get product info
    public function productInfo($id)
    {
        $product = Product::find($id);
        if (!$product) return response()->json([]);
        
        return response()->json([
            'name' => $product->name,
            'size' => $product->size,
            'unit' => $product->unit,
            'selling_price' => $product->selling_price,
            'stock_qty' => $product->stock_qty
        ]);
    }

    // Store sale
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0|max:100', // ✅ allow per-product discount %
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        // Generate invoice number
        $storeInfo = StoreInfo::first();
        $storeCode = $storeInfo ? strtoupper(substr(preg_replace('/\s+/', '', $storeInfo->name), 0, 3)) : 'AST';
        $lastSale = Sale::where('invoice_no', 'like', "{$storeCode}-INV-%")->latest()->first();
        
        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->invoice_no, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        
        $invoiceNo = "{$storeCode}-INV-{$newNumber}";

        // ✅ Calculate totals with per-item discount
        $subtotal = 0;
        foreach ($request->items as $item) {
            $lineSubtotal = $item['quantity'] * $item['unit_price'];
            $discountPct = isset($item['discount']) ? floatval($item['discount']) : 0;
            $lineSubtotal = $lineSubtotal * (1 - ($discountPct / 100));
            $subtotal += $lineSubtotal;
        }

        $globalDiscount = $request->discount ?? 0;
        $totalAmount = $subtotal - $globalDiscount;
        $paidAmount = $request->paid_amount;
        $dueAmount = max(0, $totalAmount - $paidAmount);

        // Create Sale
        $sale = Sale::create([
            'invoice_no' => $invoiceNo,
            'customer_id' => $request->customer_id,
            'sale_date' => now(),
            'total_amount' => $totalAmount,
            'discount' => $globalDiscount,
            'paid_amount' => $paidAmount,
            'due_amount' => $dueAmount,
            'notes' => $request->notes,
        ]);

        // Create Sale Items & Update Stock
        foreach ($request->items as $item) {
            $lineSubtotal = $item['quantity'] * $item['unit_price'];
            $discountPct = isset($item['discount']) ? floatval($item['discount']) : 0;
            $finalSubtotal = $lineSubtotal * (1 - ($discountPct / 100));

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount' => $discountPct, // ✅ save discount %
                'subtotal' => $finalSubtotal,
            ]);

            // Update Product Stock
            $product = Product::find($item['product_id']);
            $product->stock_qty -= $item['quantity'];
            $product->save();
        }

        return response()->json([
            'success' => true,
            'sale_id' => $sale->id,
            'invoice_no' => $invoiceNo
        ]);
    }

    // Show sale invoice PDF
    public function generatePdf($id)
    {
        $sale = Sale::with('customer', 'items.product')->find($id);
        $storeInfo = StoreInfo::first();

        // ✅ Convert due amount to words in BDT
    $dueAmount = $sale->due_amount;
        $dueInWords = ucfirst(convert_number_to_words($dueAmount)) . " Taka only";

        $pdf = Pdf::loadView('sale.invoice', compact('sale', 'storeInfo', 'dueInWords'));
        return $pdf->download('sale_invoice_' . $sale->invoice_no . '.pdf');
    }

    // Print sale invoice
    public function printInvoice($id)
    {
        $sale = Sale::with('customer', 'items.product')->find($id);
        $storeInfo = StoreInfo::first();

        // ✅ Convert due amount to words in BDT
        $dueAmount = $sale->due_amount;
        $dueInWords = ucfirst(convert_number_to_words($dueAmount)) . " Taka only";


        return view('sale.invoice-print', compact('sale', 'storeInfo', 'dueInWords'));
    }

    // Delete sale
    public function destroy($id)
    {
        $sale = Sale::find($id);
        
        // Restore product stock
        foreach ($sale->items as $item) {
            $product = $item->product;
            $product->stock_qty += $item->quantity;
            $product->save();
        }
        
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully');
    }
}
