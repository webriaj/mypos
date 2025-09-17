<?php
// app/Models/Purchase.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['vendor_id', 'purchase_date', 'total_amount'];

    public function vendor() {
        return $this->belongsTo(Vendor::class);
    }

    public function items() {
        return $this->hasMany(PurchaseItem::class);
    }
}
