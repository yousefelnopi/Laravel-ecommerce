<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsCommentsController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\Users\CategoryController;
use App\Http\Controllers\Users\ProductController;
use App\Http\Controllers\Users\NewsController;
use App\Http\Controllers\Users\CartController;
use App\Http\Controllers\Users\CartItemController;
use App\Http\Controllers\Users\OrderController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\UsermsgController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ==================== Authentication Routes ====================

// Guest routes (for non-authenticated users)
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Registration routes
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Password reset routes
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated routes (المسجلين)
Route::middleware('auth')->group(function () {
    // Logout route
    Route::post('logout', [LogoutController::class, 'logout'])->name('logout');

    // Email verification routes
    Route::get('email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::post('email/verification-notification', [VerificationController::class, 'resend'])->name('verification.send');
    Route::get('email/verified', function () {
        return view('auth.verify');
    })->name('verification.verified');

    // Verification success route
    Route::get('email/verification-success', function () {
        return view('auth.verification-success');
    })->name('verification.success');
});


// ==================== Home Route ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ==================== Categories Routes ====================
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('categories.index');

    //------

    Route::middleware('auth')->group(function () {
        Route::get('/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/', [CategoryController::class, 'store'])->name('categories.store');//->middleware('throttle:1,5');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    });

    Route::get('/{id}', [CategoryController::class, 'show'])->name('categories.show');
});


// ==================== Products Routes ====================
Route::prefix('products')->group(function () {


    Route::get('/{id}', [ProductController::class, 'show'])
        ->whereNumber('id')
        ->name('products.show');

    Route::middleware('auth')->group(function () {
        Route::get('/create/{category_id}', [ProductController::class, 'create'])->name('products.create');
        Route::post('/{category_id}', [ProductController::class, 'store'])->name('products.store');//->middleware('throttle:1,5');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });
});

// ==================== News Routes ====================
Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('news.index');

    Route::middleware('auth')->group(function () {
        Route::get('/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/', [NewsController::class, 'store'])->name('news.store');//->middleware('throttle:1,5');
        Route::get('/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/{id}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
    });

    // dynamic لازم ييجي في الآخر
    Route::get('/{id}', [NewsController::class, 'show'])->name('news.show');
});

// News comments
Route::middleware('auth')->group(function () {
    Route::post('/news/{id}/comments', [NewsCommentsController::class, 'store'])->name('comments.store');//->middleware('throttle:2,1');
    Route::put('/comments/{id}', [NewsCommentsController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{id}', [NewsCommentsController::class, 'destroy'])->name('comments.destroy');
});
// ==================== Cart & Orders Routes ====================
Route::prefix('cart')->middleware('auth')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::prefix('items')->group(function () {
        Route::post('/{product_id}', [CartItemController::class, 'store'])->name('cart.items.store');
        Route::put('/', [CartItemController::class, 'update'])->name('cart.items.update');
        Route::delete('/{id}', [CartItemController::class, 'destroy'])->name('cart.items.destroy');
    });
});

Route::prefix('orders')->middleware('auth')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/', [OrderController::class, 'store'])->name('orders.store');
    Route::put('/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// ==================== User Profile & Admin Routes ====================
Route::prefix('profile')->middleware('auth')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('users.profile');
    Route::get('/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::get('/user/{id}', [UserController::class, 'showOtherProfile'])->name('users.other.profile');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::prefix('admin')->middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users');
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('admin.destroy');

    Route::get('/orders', [OrderController::class, 'sendOrder'])->name('admin.order');
    Route::post('/orders/{id}/finish', [OrderController::class, 'finishOrder'])->name('admin.finishOrder');
    Route::post('/message', [ContactController::class, 'message'])->name('admin.message');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// للادمن Contact
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/messages', [ContactController::class, 'indexAdmin'])->name('admin.messages');
    Route::post('/admin/messages/{id}/read', [ContactController::class, 'markAsRead'])->name('admin.messages.read');
    Route::delete('/admin/messages/{id}', [ContactController::class, 'destroy'])->name('admin.messages.destroy');
});



// owner

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/owner/create', [OwnerController::class, 'create'])->name('owners.create');
    Route::post('/owner/store', [OwnerController::class, 'store'])->name('owners.store');
    Route::get('/owner/{id}/edit', [OwnerController::class, 'edit'])->name('owners.edit');
    Route::put('/owner/{id}/update', [OwnerController::class, 'update'])->name('owners.update');
});


// ==================== Messages Routes (Optional) ====================

Route::prefix('message')->group(function () {
    Route::get('/', [UsermsgController::class, 'index'])->name('messages.index');
    Route::get('/{id}/create', [UsermsgController::class, 'create'])->name('messages.create');
    Route::post('/{user}', [UsermsgController::class, 'store'])->name('messages.store');
    Route::delete('/{id}', [UsermsgController::class, 'destroy'])->name('messages.destroy');
});
//=================================

Route::get('/about', [AboutController::class, 'index'])->name('about');

