<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmail;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Contact; // لو موديل الرسائل اسمه مختلف عدّله
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon


    // app/Http/Controllers/AdminController.php


;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    // عرض لوحة التحكم الخاصة بالـ Admin / Owner
    public function dashboard()
    {
        // Cards
        $users_count      = User::count();
        $categories_count = Category::count();
        $products_count   = Product::count();
        $orders_count     = Order::count();

        // Recent users (table)
        $recent_users = User::latest()->take(8)->get();

        // Recent orders (table)
        $recent_orders = Order::with('user')
            ->latest()->take(8)->get(['id', 'user_id', 'total', 'status', 'created_at']);

        // Unread messages count + latest
        $unread_messages_count = Message::where('status', false)->count();
        $recent_messages = Message::latest()->take(5)->get(['id', 'name', 'email', 'subject', 'created_at', 'status']);

        // ---- Charts data (last 30 days) ----
        $dates = collect(range(0, 29))
            ->map(fn($i) => Carbon::today()->subDays(29 - $i)->format('Y-m-d'));

        // Sales per day (sum order totals for completed/paid statuses)
        $salesRaw = Order::select(
            DB::raw('DATE(created_at) as d'),
            DB::raw('SUM(total) as total')
        )
            ->where('created_at', '>=', Carbon::today()->subDays(29))
            ->whereIn('status', ['finished', 'paid', 'completed']) // عدّل حسب حالتك
            ->groupBy('d')
            ->pluck('total', 'd');

        $sales_series = $dates->map(fn($d) => (float) ($salesRaw[$d] ?? 0));

        // New users per day
        $usersRaw = User::select(
            DB::raw('DATE(created_at) as d'),
            DB::raw('COUNT(*) as c')
        )
            ->where('created_at', '>=', Carbon::today()->subDays(29))
            ->groupBy('d')
            ->pluck('c', 'd');

        $new_users_series = $dates->map(fn($d) => (int) ($usersRaw[$d] ?? 0));

        // Labels (DD Mon)
        $labels = $dates->map(fn($d) => Carbon::parse($d)->format('d M'));

        return view('admin.dashboard', compact(
            'users_count',
            'categories_count',
            'products_count',
            'orders_count',
            'recent_users',
            'recent_orders',
            'unread_messages_count',
            'recent_messages',
            'labels',
            'sales_series',
            'new_users_series'
        ));
    }

    // عرض فورم إضافة يوزر (Admin/Owner)
    public function create()
    {
        $user = Auth::user();

        if (!in_array($user->role, [User::ROLE_OWNER, User::ROLE_ADMIN])) {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.create');
    }

    // تخزين مستخدم جديد (Admin)
public function store(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'phone'    => 'required|string|max:20|unique:users,phone',
        'password' => 'required|string|min:8|confirmed',
        'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // رفع الصورة لو موجودة
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('users', 'public');
    }

    // إنشاء يوزر جديد بدون توثيق
    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'phone'    => $validated['phone'],
        'password' => Hash::make($validated['password']),
        'role'     => User::ROLE_ADMIN,
        'image'    => $imagePath,
    ]);

    // إرسال ايميل التفعيل
    $user->sendEmailVerificationNotification();

    return redirect()->route('admin.dashboard')
        ->with('success', 'Admin created successfully. Verification email sent!');
}





    public function index()
    {
        $user = Auth::user();

        // dd($user);
        if (in_array($user->role, [User::ROLE_OWNER, User::ROLE_ADMIN])) {
            $users = User::with('categories')->orderByRaw("
        CASE
            WHEN role = ? THEN 1
            WHEN role = ? THEN 2
            WHEN role = ? THEN 3
            WHEN role = ? THEN 4
            ELSE 5
        END
    ", [
                User::ROLE_ADMIN,
                User::ROLE_OWNER,
                User::ROLE_SELLER,
                User::ROLE_USER
            ])->get();
            return view('admin.users', compact('users'));
        }
        return redirect()->route('home');
    }
}
