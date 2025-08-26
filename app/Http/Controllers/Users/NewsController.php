<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteNewsRequest;
use App\Http\Requests\NewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $news = News::with('user')->paginate(10);
        return view('news.index', compact('news'));
    }

    public function show($id)
    {
        $news = News::with(['user', 'comments.user'])->findOrFail($id);
        return view('news.show', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->role == User::ROLE_USER) {
            return redirect()->route('news');
        }

        return view('news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewsRequest $request)
    {
        //
        $user = Auth::user();

        if (!Auth::check() || $user->role === User::ROLE_USER) {
            return redirect()->route('news.index')->with('error', 'No Permission');
        }


        $news = $request->validated();

        $slug = Str::slug($news['title']);


        $news = News::create([
            'title' => $news['title'],
            'content' => $news['content'],
            'slug' => $slug,
            'image' => $request->file('image')->store('images', 'public'),
            'user_id' => $user->id,
        ]);

        if ($news) {
            return redirect()->route('news.index')->with('success', 'News created successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to create news.');
        }
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $news = News::findOrFail($id);
        $user = Auth::user();

        if ($news->user_id !== $user->id) {
            return redirect()->route('news.show', $id)->with('error', 'No Permission');
        }

        return view('news.edit', compact('news'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(UpdateNewsRequest $request, News $news)
    {
        // البيانات اللي اتأكدنا من صحتها
        $user = Auth::user();
        if ($news->user_id !== $user->id) {
            return redirect()->route('news.index')->with('error', 'No Permission');
        }

        $data = $request->validated();


        // لو في slug في الطلب، نولده بناءً على العنوان (أو نستخدم اللي جاي من المستخدم إذا موجود)
        if ($request->title) {
            $data['slug'] = Str::slug($data['title']);
        }

        // معالجة رفع الصورة لو موجودة
        if ($request->hasFile('image')) {

            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        // تحديث البيانات في قاعدة البيانات
        $updated = $news->update($data);

        if ($updated) {
            return redirect()->route('news.show', $news->id)->with('success', 'News updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update news.');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $user = Auth::user();
        $news = News::findOrFail($id);

        // يمنع المستخدمين العاديين (ROLE_USER) من الحذف أو إذا مش مسجل دخول
        if (!$user || $user->role == User::ROLE_USER) {
            return redirect()->back()->with('error', 'No Permission');
        }

        // يسمح فقط لصاحب الخبر أو للأدمن/المالك بالحذف
        if ($news->user_id === $user->id || in_array($user->role, [User::ROLE_ADMIN, User::ROLE_OWNER])) {

            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $news->delete();
            return redirect()->route('news.index')->with('success', 'Succesfuly deleted news.');
        }

        // إذا لم يتحقق الشرط
        return redirect()->back()->with('error', 'No permission to delete news.');
    }
}
