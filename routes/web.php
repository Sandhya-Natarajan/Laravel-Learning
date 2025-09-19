<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', function () {
    return view('home');
});

//Route::view('/welcome', 'home');

/* Route::get('/about/{name}', function ($name) {
    return view('about',['name'=>$name]);
}); */

route::view('/about','about');

route::view('/service','service');

//Route::redirect('/about', '/service', 301);

route::get('/user',[UserController::class,'getUser']);
route::get('/userdetails/{name}',[UserController::class,'aboutUser']);
route::view('/about-login','admin.index');


