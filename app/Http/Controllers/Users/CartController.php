<?php
namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class CartController extends Controller
{
    // إنشاء الكارت (لو مش موجود)

        public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to view your cart.');
        }

        $cart = $user->cart;

        if (!$cart) { 
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $cart->load('cartItems.product');

        return view('cart.index', compact('cart'));
    }

    public function store()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to create a cart.');
        }

        // التأكد أن الكارت مش موجود
        if (!$user->cart) {
            Cart::create(['user_id' => $user->id]);
            return redirect()->route('cart.index')->with('success', 'Cart created successfully.');
        }

        return redirect()->route('cart.index')->with('info', 'You already have a cart.');
    }

    // عرض الكارت


    // حذف الكارت بالكامل
    public function destroy()
    {
        $user = Auth::user();
        if (!$user || !$user->cart) {
            return redirect()->route('login')->with('error', 'You do not have a cart to delete.');
        }

        $user->cart->cartItems()->delete(); // حذف كل المنتجات من الكارت
        $user->cart->delete(); // حذف الكارت نفسه

        return redirect()->route('home')->with('success', 'Cart deleted successfully.');
    }
}
