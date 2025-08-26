<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

public function login(LoginRequest $request)
{
    $credentials = $request->validated();

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Check if email is verified - exclude Admin and Owner accounts
        if (!$user->hasVerifiedEmail() && $user->role !== User::ROLE_ADMIN && $user->role !== User::ROLE_OWNER) {
            // Send verification email
            $user->sendEmailVerificationNotification();

            Auth::logout();
            return redirect()->route('login')
                ->with('info', 'A verification email has been sent to your email address. Please verify your email before logging in.');
        }

        // Redirect based on role
        if ($user->role === User::ROLE_ADMIN || $user->role === User::ROLE_OWNER) {
            return redirect()->route('admin.dashboard')->with('success', 'Login successful');
        } elseif ($user->role === User::ROLE_USER || $user->role === User::ROLE_SELLER) {
            return redirect()->route('home')->with('success', 'Welcome Back!');
        }

        Auth::logout();
        return redirect()->route('login')->with('error', 'Unauthorized role');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}

}
