<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use App\Models\OwnerData;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller  // هنا صحح الاسم
{
    public function index()
    {
        $categories = Category::with('user')->paginate(15);
        $news = News::latest()->take(6)->get();
        $owners = OwnerData::getOwnersList();
        //    dd($owners);


        return view('index', compact('categories', 'news', 'owners'));
    }
}
