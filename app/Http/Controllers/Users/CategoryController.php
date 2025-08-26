<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Component\CategoryRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    //
    public function index() // Use It In Users/category.blade.php Display all categories
    {
        $categories = Category::with('user')->paginate(15);
        return view('category.index', compact('categories'));
    }


    public function create()
    {
        // هنا ممكن ترجع فورم إنشاء كاتيجوري جديد
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        if ($user->role == User::ROLE_USER) {
            return redirect()->route('home');
        }
        return view('category.create_category');
    }

    public function store(CategoryRequest $request)
    {
        // تأكد من تسجيل الدخول
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to create a category.');
        }

        // البيانات اللي عدت الفاليديشن
        $data = $request->validated();
        $data['user_id'] = $user->id; // إضافة صاحب الكاتيجوري

        // حفظ الصورة لو موجودة
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('img/categories', 'public');
        }

        // إنشاء الكاتيجوري
        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }


    public function edit($id)
    {
        $user = Auth::user();
        if ($user->id != Category::findOrFail($id)->user_id) {
            return redirect()->route('users.index')->with('error', 'You are not authorized to edit this category.');
        }
        $category = Category::findOrFail($id);
        return view('category.edit-category', compact('category'));
    }
    public function update(CategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validated();

        // إزالة القيم null علشان ما تمسحش القيم القديمة
        $data = array_filter($data, fn($value) => !is_null($value));

        // Delete the image if it exists to avoid Data congestion If a new image is uploaded
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }


        $category->update($data);

        return redirect()->route('cart.index')->with('success', 'Category updated successfully.');
    }
    public function show($id)
    {
        $category = Category::with(['user', 'products' => function ($query) {
            $query->where('stock', '>', 0); // فلترة المنتجات المتاحة فقط
        }])->findOrFail($id);

        return view('category.show', compact('category'));
    }


    public function destroy(CategoryRequest $request, $id)
    {
        $category = Category::with('products')->findOrFail($id);

        // حذف كل المنتجات المرتبطة بالكاتيجوري أولاً
        foreach ($category->products as $product) {
            // حذف صورة المنتج إذا كانت موجودة
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // حذف المنتج نفسه
            $product->delete();
        }

        // حذف صورة الكاتيجوري إذا كانت موجودة
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        // حذف الكاتيجوري نفسها
        $category->delete();

        return back()->with('success', 'Category and all its products deleted successfully.');
    }
}
