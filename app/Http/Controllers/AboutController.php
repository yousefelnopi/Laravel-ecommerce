<?php

namespace App\Http\Controllers;

use App\Models\OwnerData;
use App\Models\User;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    //
public function index()
{
    // INFO About Our
    $admins = User::where('role', User::ROLE_ADMIN)
        ->select('name', 'email', 'image', 'phone')
        ->get();

        $owners = OwnerData::getOwnersList();

    return view('about', compact('admins' ,'owners'));
}




}
