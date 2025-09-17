<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // Show all purchases
    public function index()
    {
        $purchases = Purchase::with('vendor')->latest()->paginate(20);
        return view('purchase.index', compact('purchases'));
    }

    // Show form to create new purchase
    public function create()
    {
        $vendors = Vendor::all();
        $products = Product::all();
        return view('purchase.create', compact('vendors', 'products'));
    }

    // Store purchase
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Generate invoice number
            $invoiceNo = 'PUR-' . now()->format('Y') . '-' . str_pad(Purchase::count() + 1, 4, '0', STR_PAD_LEFT);

            // Calculate total amount
            $totalAmount = collect($request->items)->sum(fn($item) => $item['quantity'] * $item['unit_price']);

            // Create Purchase
            $purchase = Purchase::create([
                'vendor_id' => $request->vendor_id,
                'invoice_no' => $invoiceNo,
                'purchase_date' => now(),
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'due_amount' => $totalAmount,
            ]);

            // Create Purchase Items & Update Stock
            foreach ($request->items as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);

                // Increase stock
                DB::table('products')
                    ->where('id', $item['product_id'])
                    ->update([
                        'stock_qty' => DB::raw('COALESCE(stock_qty, 0) + ' . $item['quantity']),
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'purchase_id' => $purchase->id,
                'message' => 'Purchase created successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating purchase: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Generate PDF
    public function generatePdf($id)
    {
        $purchase = Purchase::with('vendor', 'items.product')->findOrFail($id);

        $pdf = Pdf::loadView('purchase.invoice', compact('purchase'));
        return $pdf->download('purchase_invoice_' . $id . '.pdf');
    }

    // Delete purchase
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $purchase = Purchase::with('items.product')->findOrFail($id);

            // Decrease stock for each item
            foreach ($purchase->items as $item) {
                DB::table('products')
                    ->where('id', $item->product_id)
                    ->update([
                        'stock_qty' => DB::raw('GREATEST(COALESCE(stock_qty, 0) - ' . $item->quantity . ', 0)'),
                        'updated_at' => now(),
                    ]);
            }

            // Delete purchase items & purchase
            $purchase->items()->delete();
            $purchase->delete();

            DB::commit();

            return redirect()->route('purchase.index')->with('success', 'Purchase deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('purchase.index')->with('error', 'Error deleting purchase: ' . $e->getMessage());
        }
    }
}
