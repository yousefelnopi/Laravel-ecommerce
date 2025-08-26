<?php

namespace App\Http\Requests\Component;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = Auth::user();
        
        $category = $this->route('id') ? Category::find($this->route('id')) : null;

        if (! $user) {
            return false;
        }

        // إنشاء (POST) → Owner, Admin, Seller
        if ($this->isMethod('post')) {
            return in_array($user->role, [User::ROLE_OWNER, User::ROLE_ADMIN, User::ROLE_SELLER]);
        }

        // حذف (DELETE) → Owner, Admin أو صاحب الكاتيجوري
        if ($this->isMethod('delete')) {
            return in_array($user->role, [User::ROLE_OWNER, User::ROLE_ADMIN])
                || ($category && $user->id == $category->user_id);
        }

        // تعديل (PUT/PATCH) → فقط صاحب الكاتيجوري
        return $category && $user->id == $category->user_id;
    }



    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // If Method is DELETE, no rules are needed
        if ($this->isMethod('delete')) {
            return [];
        }

        //Validation rules for create and update

        $rules = [
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];

        if ($this->isMethod('post')) { // create
            $rules['name'] = 'required|string|max:255|unique:categories,name';
            $rules['status'] = 'required|boolean';
        } else { // update
            $rules['name'] = 'sometimes|string|max:255|unique:categories,name,' . $this->route('id');
            $rules['status'] = 'sometimes|boolean';
        }

        return $rules;
    }
}
