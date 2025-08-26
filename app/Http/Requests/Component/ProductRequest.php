<?php

namespace App\Http\Requests\Component;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = Auth::user();
        $product = $this->route('id') ? Product::find($this->route('id')) : null;

        if (! $user) {
            return false;
        }

        // إنشاء (POST) → Owner, Admin, Seller
        if ($this->isMethod('post')) {
            return in_array($user->role, [
                User::ROLE_OWNER,
                User::ROLE_ADMIN,
                User::ROLE_SELLER
            ]);
        }

        // تعديل (PUT/PATCH) → فقط صاحب الكاتيجوري
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return $product && $product->category && $product->category->user_id == $user->id;
        }

        // حذف (DELETE) → Owner, Admin أو صاحب الكاتيجوري
        if ($this->isMethod('delete')) {
            return in_array($user->role, [User::ROLE_OWNER, User::ROLE_ADMIN]) ||
                ($product && $product->category && $product->category->user_id == $user->id);
        }

        return false;
    }


    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        if ($this->isMethod('delete')) {
            return [];
        }

        $rules = [
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'status'      => 'boolean',
        ];

        if ($this->isMethod('post')) {
            $rules['name'] = 'required|string|max:255|unique:products,name';
            // احذف category_id من الفورم لأنك هتستخدم $id من route
        } else { // update
            $rules['name'] = 'sometimes|string|max:255|unique:products,name,' . $this->route('id');
            $rules['category_id'] = 'exists:categories,id'; // في التحديث ممكن تحتاجه لو حبيت تغيّر الكاتيجوري
        }

        return $rules;
    }
}
