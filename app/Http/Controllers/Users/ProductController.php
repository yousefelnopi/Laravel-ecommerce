<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Component\ProductRequest;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function create($category_id)
    {
        $category = Category::findOrFail($category_id); // جلب الكاتيجوري كامل
        return view('product.create-product', compact('category'));
    }

    public function store(ProductRequest $request, $id)
    {
        $data = $request->validated();

        // التحقق من صلاحيات المستخدم على الكاتيجوري
        $category = Category::findOrFail($id);
        if ($category->user_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $data['category_id'] = $id; // من route فقط، مش من الفورم

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['slug'] = Str::slug($data['name']);
        Product::create($data);

        return redirect()->route('categories.show', $id)->with('success', 'Product created successfully.');
    }




    public function edit($id) // edit product [Seller, Admin, Owner] through Form
    {
        $product = Product::find($id);
        $categories = Category::find($product->category_id);
        $user = Auth::user();
        if ($categories->user_id != $user->id)
            return redirect()->route('home')->with('error', 'You are not authorized to edit this product.');

        return view('product.edit-product', compact('product','categories'));

    }


public function update(ProductRequest $request, $id) // update product [Seller, Admin, Owner]
{
    // جلب المنتج
    $product = Product::findOrFail($id);

    // جلب البيانات بعد الفاليديشن
    $data = $request->validated();

    // رفع الصورة لو موجودة
    if ($request->hasFile('image')) {
        // حذف الصورة القديمة إذا كانت موجودة
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    // توليد slug إذا تم تعديل الاسم
    if (isset($data['name'])) {
        $data['slug'] = Str::slug($data['name']);
    }

    // تسجيل الـ category_id تلقائيًا من المنتج الحالي
    $data['category_id'] = $product->category_id;

    // تحديث المنتج
    $product->update($data);

    // إعادة التوجيه مع رسالة نجاح
    return redirect()
        ->route('categories.show' ,$product->category_id )
        ->with('success', 'Product updated successfully.');
}


    public function destroy(ProductRequest $request, $id) // delete product [Seller, Admin, Owner]
    {
        // جلب المنتج
        $product = Product::findOrFail($id);

        // جلب الفئة
        $category = Category::find($product->category_id);
        $user = Auth::user();
        if ($category->user_id != $user->id)
            return redirect()->view('errors.403')->with('error', 'You are not authorized to delete this product');


        // حذف الصورة إذا كانت موجودة
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // حذف المنتج
        $product->delete();

        // إعادة التوجيه مع رسالة نجاح
        return redirect()
            ->route('categories.show', $category->id)
            ->with('success', 'Product deleted successfully.');
    }




    public function show($id)
    {
        $product = Product::with('category.products')->findOrFail($id);
        return view('product.show-product', compact('product'));
    }


}
