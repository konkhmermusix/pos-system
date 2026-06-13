<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // ត្រូវ Import នេះ

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'customer_id',
        'invoice_no',
        'total_amount',
        'discount_amount',
        'received_amount',
        'change_amount',
        'payment_method'
    ];

    /**
     * កំណត់ទំនាក់ទំនងថា Sale មួយ មាន SaleItems ច្រើន
     */
    public function saleItems(): HasMany
    {
        // កុំភ្លេចដាក់ឈ្មោះឲ្យត្រូវតាមដែលអ្នកហៅក្នុង Controller (saleItems)
        return $this->hasMany(SaleItem::class, 'sale_id');
    }

    /**
     * (បន្ថែម) ទំនាក់ទំនងទៅកាន់ Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
}