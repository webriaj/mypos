<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInfo;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'name',
        'address',
        'phone',
        'email',
    ];

    // Auto-generate customer code based on store name
    protected static function booted()
    {
        static::creating(function ($customer) {
            $store = StoreInfo::first();
            $storeCode = $store ? strtoupper(substr(preg_replace('/\s+/', '', $store->name), 0, 2)) : 'ST';
            $lastCustomer = Customer::where('customer_code', 'like', "CU{$storeCode}%")->latest()->first();

            if ($lastCustomer) {
                $lastNumber = (int) substr($lastCustomer->customer_code, -3);
                $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '001';
            }

            $customer->customer_code = "CU{$storeCode}{$newNumber}";
        });
    }
}
