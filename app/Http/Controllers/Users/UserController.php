<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class UserController extends Controller
{
    /**
     * عرض البروفايل أو لوحة التحكم
     */
public function index()
{
    $currentUser = Auth::user();

    if (!$currentUser) {
        return redirect()->route('login');
    }

    if (in_array($currentUser->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
        return redirect()->route('admin.dashboard');
    }

    $user = User::with(['categories.products', 'orders', 'news']) // 👈 هنا زدنا news
        ->findOrFail($currentUser->id);

    return view('profile.index', compact('user'));
}


    /**
     * عرض نموذج التعديل
     */
    public function edit($id = null)
    {
        $user = $id ? User::findOrFail($id) : Auth::user();

        // التحقق من الصلاحيات
        if ($user->id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * تحديث بيانات المستخدم الحالي
     */
    public function update(Request $request, $id)
    {
        $currentUser = Auth::user();

        if (!$currentUser) {
            return redirect()->route('login')->with('error', 'You must be logged in.');
        }

        // التحقق من المدخلات
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'email' => 'required|email|unique:users,email,' . $currentUser->id,
            'old_password' => 'required',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // التحقق من الباسورد القديم
        if (!Hash::check($request->old_password, $currentUser->password)) {
            return back()->withErrors(['old_password' => 'The current password is incorrect.'])->withInput();
        }

        // تحديث الاسم والإيميل
        $currentUser->name = $request->name;
        $currentUser->email = $request->email;

        // تحديث الصورة
        if ($request->hasFile('image')) {
            $this->deleteFileIfExists($currentUser->image);
            $path = $request->file('image')->store('profiles', 'public');
            $currentUser->image = $path;
        }

        // تحديث الباسورد (لو المستخدم كتب واحد جديد)
        if ($request->filled('password')) {
            $currentUser->password = Hash::make($request->password);
        }

        // تحديث الدور (role) لو تم تحديده
        if ($request->has('role')) {
            $currentUser->role = User::ROLE_SELLER;
        }

        $currentUser->save();

        return redirect()->route('users.profile')->with('success', 'Profile updated successfully.');
    }

    /**
     * تحديث دور المستخدم (للأدمن/المالك)
     */

    /**====================================== Is Runing */
    public function updateRole(Request $request, $id)
    {
        $currentUser = Auth::user();

        if (!in_array($currentUser->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
            return redirect()->route('users.index')->with('error', 'You are not authorized to update user roles.');
        }

        $user = User::findOrFail($id);

        if ($currentUser->role === User::ROLE_ADMIN && $user->role === User::ROLE_OWNER) {
            return redirect()->route('users.index')->with('error', 'Admins cannot modify Owners.');
        }

        $request->validate([
            'role' => 'required|in:' . implode(',', [
                User::ROLE_OWNER,
                User::ROLE_ADMIN,
                User::ROLE_SELLER,
                User::ROLE_USER
                ])
        ]);

        $user->role = $request->role;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User role updated successfully.');
    }

    /**
     * عرض نموذج التعديل (بيانات أو صلاحيات)
    */
    public function showEditForm($id = null)
    {
        $currentUser = Auth::user();
        $id = $id ?? $currentUser->id;
        $user = User::findOrFail($id);

        if ($currentUser->id === (int) $id) {
            return view('users.profile.edit-profile', ['user' => $user, 'editMode' => 'self']);
        }

        if (in_array($currentUser->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
            return view('admin.edit_user_role', ['user' => $user, 'editMode' => 'role']);
        }

        return redirect()->route('users.profile')->with('error', 'You cannot edit this profile.');
    }

    /**====================================== */



    /**
     * حذف مستخدم وكل بياناته
     */
    public function destroy($id)
    {
        $currentUser = Auth::user();
        $user = User::with('categories.products')->findOrFail($id);

        if ($currentUser->id !== $user->id && !in_array($currentUser->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
            return redirect()->route('home')->with('error', 'You are not authorized to delete this account.');
        }

        if ($currentUser->role === User::ROLE_ADMIN && $user->role === User::ROLE_OWNER) {
            return redirect()->route('admin.dashboard')->with('error', 'Admins cannot delete Owners.');
        }

        // حذف الصور والبيانات المرتبطة
        $this->deleteFileIfExists($user->image);

        foreach ($user->categories as $category) {
            $this->deleteFileIfExists($category->image);
            foreach ($category->products as $product) {
                $this->deleteFileIfExists($product->image);
                $product->delete();
            }
            $category->delete();
        }

        if (method_exists($user, 'orders')) {
            $user->orders()->delete();
        }

        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User and all related data deleted successfully.');
    }

    /**
     * عرض بروفايل مستخدم آخر
     */
public function showOtherProfile($id)
{
    $user = User::with(['categories.products', 'news'])->findOrFail($id);

    if (Auth::check() && $user->id === Auth::id()) {
        return redirect()->route('users.profile');
    }

    return view('profile.other_profile', compact('user'));
}


    /**
     * دالة مساعدة لحذف أي ملف لو موجود
     */
    private function deleteFileIfExists($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }



}
