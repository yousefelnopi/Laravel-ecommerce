<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    //
    protected $table = 'cart_items';
    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];



    //Relation With Cart
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    //Relation With Product

    public function product()
    {
        return $this->belongsTo(Product::class); // منتج من قسم الأدمن
    }

    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->product->price;
    }
}
