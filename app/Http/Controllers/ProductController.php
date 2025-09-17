<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Exports\ProductsExport;

class ProductController extends Controller
{
    public function index() {
        $products = Product::with('brand', 'category')->latest()->get();
        $brands = Brand::all();
        $categories = Category::all();
        return view('products.index', compact('products', 'brands', 'categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'product_id' => 'required|unique:products,product_id',
            'name' => 'required|string|max:255',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        Product::create($request->all());
        return redirect()->back()->with('success', 'Product added successfully.');
    }

    public function update(Request $request, Product $product) {
        $request->validate([
            'product_id' => 'required|unique:products,product_id,' . $product->id,
            'name' => 'required|string|max:255',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $product->update($request->all());
        return redirect()->back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully.');
    }

    // ----- Excel -----
    public function exportExcel() {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }

    public function importExcel(Request $request) {
        $request->validate(['excel_file' => 'required|file|mimes:xlsx,xls']);
        Excel::import(new ProductsImport, $request->file('excel_file'));
        return redirect()->back()->with('success', 'Products imported successfully.');
    }
}
