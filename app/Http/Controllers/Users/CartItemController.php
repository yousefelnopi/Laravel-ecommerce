<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartItemController extends Controller
{
    /**
     * إضافة منتج إلى الكارت
     */
public function store(Request $request, $product_id)
{
    // ✅ Validate request
    $validated = $request->validate([
        'quantity' => 'integer|min:1'
    ]);
    $quantity = $validated['quantity'];

    // ✅ Check product
    $product = Product::findOrFail($product_id);

    // ✅ Check authentication
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login')->with('error', 'You must be logged in to add items to the cart.');
    }

    // ✅ Check stock
    if ($quantity > $product->stock) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', "Only {$product->stock} items are available in stock.");
    }

    // ✅ Get or create cart
    $cart = $user->cart ?: Cart::create(['user_id' => $user->id]);

    // ✅ Check if product already exists in cart
    $cartItem = $cart->cartItems()->where('product_id', $product->id)->first();

    if (!$quantity) {
        $quantity = 1;
    }

    if ($cartItem) {
        // Check if total exceeds stock
        if ($cartItem->quantity + $quantity > $product->stock) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', "Only {$product->stock} items are available in stock.");
        }

        $cartItem->increment('quantity', $quantity);
    } else {
        $cart->cartItems()->create([
            'product_id' => $product->id,
            'quantity' => $quantity
        ]);
    }

    return redirect()->route('cart.index')->with('success', 'Item added to cart successfully.');
}





    /**
     * تحديث كميات المنتجات في الكارت
     */
    public function update(Request $request)
    {
        $quantities = $request->input('quantities', []);

        foreach ($quantities as $itemId => $quantity) {
            $cartItem = CartItem::find($itemId);

            if ($cartItem && $cartItem->cart->user_id === Auth::id()) {
                $product = $cartItem->product;

                // check stock
                if ($quantity > $product->stock) {
                    return redirect()->route('cart.index')->with(
                        'error',
                        "Not enough stock for {$product->name}. Only {$product->stock} available."
                    );
                }

                // update quantity
                $cartItem->update(['quantity' => (int)$quantity]);
            }
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }



    /**
     * حذف منتج من الكارت
     */
    public function destroy($id)
    {
        $cartItem = CartItem::findOrFail($id);

        // التحقق من ملكية المنتج
        if ($cartItem->cart->user_id !== Auth::id()) {
            view(403, 'Unauthorized action.');
        }

        $cartItem->delete();
        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    /**
     * مسح الكارت بالكامل
     */
}
