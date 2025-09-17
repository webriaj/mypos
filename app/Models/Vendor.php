<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_code',
        'name',
        'address',
        'phone',
        'email',
    ];

    // Auto-generate vendor code
    protected static function booted()
    {
        static::creating(function ($vendor) {
            $vendor->vendor_code = 'VND' . Str::upper(Str::random(6));
        });
    }
}
