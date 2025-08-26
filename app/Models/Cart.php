<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
    ];



    // app/Models/Users/Cart.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
