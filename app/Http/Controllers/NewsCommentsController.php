<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsComments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsCommentsController extends Controller
{
    //

    public function store(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // جيب الخبر
        $new = News::findOrFail($id);

        // Validation
        $validated = $request->validate([
            'comment' => 'required|string|max:500'
        ]);

        // إضافة بيانات إضافية
        $validated['user_id'] = Auth::id();
        $validated['new_id'] = $new->id;

        // إنشاء الكومنت
        NewsComments::create($validated);

        return redirect()->back()->with('success', 'Comment added successfully!');
    }


    public function update(Request $request, $id)
    {
        $comment = NewsComments::findOrFail($id);

        // التأكد إن اليوزر هو صاحب الكومنت
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $comment->update([
            'comment' => $validated['comment'],
        ]);

        return redirect()->back()->with('success', 'Comment updated successfully!');
    }


    public function destroy($id)
    {
        $comment = NewsComments::findOrFail($id);

        // نفس الفكرة: بس المالك أو الأدمن يقدر يمسح
        if ($comment->user_id !== Auth::id() && !in_array(Auth::user()->role ,[User::ROLE_ADMIN ,User::ROLE_OWNER ] ) ){
            abort(403, 'Unauthorized action.');
        }


        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}
