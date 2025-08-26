<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        // التحقق من صحة البيانات
        $validatedData = $request->validated();

        // معالجة الصورة (لو فيه صورة مرفوعة)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profiles', 'public');
        }

        // تحديد الدور
        $role = $request->has('is_seller') ? User::ROLE_SELLER : User::ROLE_USER;

        // إنشاء المستخدم
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'image' => $imagePath,
            'password' => Hash::make($validatedData['password']),
            'role' => $role
        ]);

        // Send email verification notification using Laravel's built-in system
        $user->sendEmailVerificationNotification();

        // تسجيل الدخول تلقائي بعد التسجيل
        Auth::login($user);

        return redirect()->route('verification.notice')->with('status', 'Verification link sent! Please check your email to verify your account.');
    }
}
