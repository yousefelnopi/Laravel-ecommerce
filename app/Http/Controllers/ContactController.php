<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    // صفحة الفورم العادي
    public function index()
    {
        if(!Auth::check())
        {
            return redirect()->route(
                'login'
            );
        }
        return view('contact');
    }

    // تخزين الرسالة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);
        $validated['user_id'] = Auth::id();

        Message::create($validated);

        return redirect()->route('home')->with('success', 'Message Sent Successfully!');
    }

    // عرض الرسائل للادمن فقط
    public function indexAdmin()
    {
        $user = Auth::user();

        if (!in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {
            return redirect()->route('home');
        }

        // عرض الرسائل حسب الحالة (sended فقط)
        $messages = Message::With('user')->where('status', 'sended')->get();

        return view('admin.messages', compact('messages' ));
    }

    // تحديث حالة الرسالة
    public function markAsRead($id)
    {
        $message = Message::findOrFail($id);
        $message->update(['status' => 'reading']);

        return redirect()->back()->with('success', 'Message marked as read!');
    }

    // حذف الرسالة
public function destroy($id)
{
    $message = Message::findOrFail($id);
    $message->delete();

    return redirect()->back()->with('success', 'Message deleted successfully!');
}


}
