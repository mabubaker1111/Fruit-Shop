<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'product_name',
        'quantity',
        'price',
        'total', // ✅ total column match migration se
        'payment_id',
        'payment_status',
        'name',
        'email',
        'address',
        'phone',
        'note',
    ];
}
