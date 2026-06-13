<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'points',
        'email',
        'total_spent',
        'status'
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
