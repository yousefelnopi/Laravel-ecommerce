<?php

namespace App\Http\Controllers;

use App\Models\OwnerData;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    // صفحة إنشاء بيانات Owner
    public function create()
    {
        $user = Auth::user();

        if ($user->role !== User::ROLE_OWNER) {
            return redirect()->route('home');
        }

        return view('admin.owner');
    }

    // حفظ بيانات Owner جديدة
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== User::ROLE_OWNER) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:owners,email',
            'note'      => 'nullable|string|max:500',
            'facebook'  => 'nullable|url',
            'instagram' => 'nullable|url',
            'linkedin'  => 'nullable|url',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('owners', 'public');
        }

        $validated['user_id'] = $user->id;

        OwnerData::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Owner data created successfully!');
    }



    // صفحة تعديل بيانات Owner
    public function edit($id)
    {
        $owner = OwnerData::findOrFail($id);

        // يتأكد إن اللي بيعدل هو صاحب البيانات
        if ($owner->user_id !== Auth::id()) {
            return redirect()->route('owners.index')->with('error', 'Unauthorized!');
        }

        return view('admin.update-owner', compact('owner'));
    }

    // تحديث بيانات Owner
    public function update(Request $request, $id)
    {
        $owner = OwnerData::findOrFail($id);

        if ($owner->user_id !== Auth::id()) {
            return redirect()->route('owners.index')->with('error', 'Unauthorized!');
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:owners,email,' . $owner->id,
            'note'      => 'nullable|string|max:500',
            'facebook'  => 'nullable|url',
            'instagram' => 'nullable|url',
            'linkedin'  => 'nullable|url',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('owners', 'public');
        }

        $owner->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Owner data updated successfully!');
    }
}
