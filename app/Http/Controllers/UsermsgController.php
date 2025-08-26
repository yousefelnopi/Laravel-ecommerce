<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Usermsg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsermsgController extends Controller
{
    // عرض كل الرسائل اللي وصلت للمستخدم الحالي
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $messages = Usermsg::where('profile_id', Auth::id())
            ->with('sender')
            ->latest()
            ->get();

        return view('message.index', compact('messages'));
    }

    // عرض فورم إنشاء رسالة
    public function create($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($id);

        return view('message.create', compact('user'));
    }

    // حفظ رسالة جديدة
    public function store(Request $request, $receiverId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Usermsg::create([
            'user_id'    => Auth::id(),
            'profile_id' => $receiverId,
            'title'      => $request->title,
            'message'    => $request->message,
        ]);

        return redirect()->route('users.other.profile' ,$receiverId )->with('success', 'Message sent successfully!');
    }


    // حذف رسالة (المستقبل بس هو اللي يقدر يمسح)
    public function destroy($id)
    {
        $msg = Usermsg::findOrFail($id);

        if ($msg->profile_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $msg->delete();

        return back()->with('success', 'Message deleted.');
    }
}
