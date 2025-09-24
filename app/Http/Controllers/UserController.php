<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;

class UserController extends Controller
{
    //
Route::get('logout', [UserController::class, 'logout']);

    function getUser()
    {
        return view("user");
    }

    function aboutUser($name)
    {
        return view('userdetails',['name'=>$name]);
    }

    function userLogin()
    {
        return view("admin.index");
    }

    function login(Request $request){

        $request=session()->put('user', $request->input('user'));
        echo session('user');

    }

    function logout()
    {
        session()->pull('user');
        return redirect('profile');
    }

}
