<?php

namespace App\Models;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $table = 'products';
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category_id',
        'image',
        'status'
    ];
    protected $hidden = ['created_at', 'updated_at'];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot('quantity', 'price');
    }

    public function CartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
