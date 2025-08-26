<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // عرض كل الطلبات لليوزر الحالي
    public function index() // يستحسن تبق فى ال Profile
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('orderItems.product')
            ->latest()
            ->get();

        return view('profile.index', compact('orders'));
    }

    // عرض تفاصيل طلب واحد
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('orderItems.product')
            ->findOrFail($id);

        return view('order.show', compact('order'));
    }

    // إنشاء طلب جديد من الكارت
    // OrderController.php
    public function store(Request $request)
    {
        $user = Auth::user();

        // تحقق من وجود سلة تسوق
        if (!$user->cart) {
            return redirect()->route('cart.index')->with('error', 'Cart not found');
        }


        $cartItems = $user->cart->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            $order = DB::transaction(function () use ($user, $cartItems) {
                $total = $cartItems->sum(function ($item) {
                    return $item->product->price * $item->quantity;
                });

                // إنشاء الطلب
                $order = Order::create([
                    'user_id' => $user->id,
                    'status' => 'pending',
                    'total' => $total,
                ]);

                // إضافة عناصر الطلب
                foreach ($cartItems as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'quantity' => $cartItem->quantity,
                        'price' => $cartItem->product->price,
                    ]);
                }

                // حذف عناصر السلة
                $user->cart->cartItems()->delete();

                return $order;
            });

            return redirect()->route('orders.show', $order->id)->with('success', 'Order created successfully!');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Error creating order: ' . $e->getMessage());
        }
    }
    // إلغاء الطلب (اختياري)
    public function cancel($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('cart.index')->with('success', 'The order has been cancelled');
    }

    // OrderController.php

    public function sendOrder()
    {
        $user = Auth::user();

        // هات الأوردرات pending بس
        $orders = Order::with('user', 'orderItems.product')
            ->where('status', 'pending')
            ->get();

        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
            return view('admin.show-orders', compact('orders'));
        }

        return redirect()->route('home')->with('error', 'Not Have Permission');
    }

    public function finishOrder($id)
    {
        $user = Auth::user();

        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
            return redirect()->route('home')->with('error', 'Unauthorized');
        }

        $order = Order::with('orderItems.product')->findOrFail($id);

        // تحديث حالة الطلب
        $order->status = 'paid';
        $order->save();

        // تقليل المخزون لكل منتج
        foreach ($order->orderItems as $item) {
            $product = $item->product;
            if ($product->stock >= $item->quantity) {
                $product->stock -= $item->quantity;
                $product->save();
            } else {
                return redirect()->route('admin.order')->with('error', "Not enough stock for {$product->name}");
            }
        }

        return redirect()->route('admin.order')->with('success', "Order #{$order->id} marked as Paid and stock updated.");
    }
}
