<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields (fillable)
     *
     * Yeh woh columns hain jo mass assignment se fill kiye ja sakte hain
     * jaise create() ya update() me directly.
     */
    protected $fillable = [
        'title',
        'name',
        'description',
        'image',
        'sale_price',
        'buy_price',
        'stock',
    ];

    /**
     * Accessor for Image URL (optional)
     *
     * Agar tum chaho to front-end me image ka full URL directly le sakte ho:
     * $product->image_url
     */
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('assets/img/no-image.png');
    }
}
