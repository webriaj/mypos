<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StoreInfo;
use App\Models\Sale; // assume you have a Sale model

class InvoiceController extends Controller
{
    public function show($saleId)
    {
        $sale = Sale::findOrFail($saleId);
        $storeInfo = StoreInfo::first();

        $template = $storeInfo->invoice_template ?? 'template1';

        return view("invoices.$template", compact('sale', 'storeInfo'));
    }
}

