<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::select('product_id', 'name', 'size', 'unit', 'barcode', 'brand_id', 'category_id', 'buying_price', 'selling_price')->get();
    }

    public function headings(): array
    {
        return ['product_id','name','size','unit','barcode','brand_id','category_id','buying_price','selling_price'];
    }
}
