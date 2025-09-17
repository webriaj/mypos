<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    use Importable;

    public function model(array $row)
    {
        return Product::updateOrCreate(
            ['product_id' => $row['product_id']],
            [
                'name' => $row['name'],
                'size' => $row['size'] ?? null,
                'unit' => $row['unit'] ?? null,
                'barcode' => $row['barcode'] ?? null,
                'brand_id' => $row['brand_id'] ?? null,
                'category_id' => $row['category_id'] ?? null,
                'buying_price' => $row['buying_price'] ?? 0,
                'selling_price' => $row['selling_price'] ?? 0,
            ]
        );
    }
}
