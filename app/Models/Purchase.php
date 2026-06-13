<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'supplier_id',
        'reference_no',
        'total_amount',
        'purchase_date'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
