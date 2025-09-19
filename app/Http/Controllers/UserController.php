<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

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

}
