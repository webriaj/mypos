<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'name',
        'address',
        'contact',
        'email',
        'website',
        'social_link',
        'bank_acc_no',
        'bank_acc_name',
        'bank_branch',
        'bank_routing_no',
        'invoice_template',
    ];
}
