<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;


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

route::get('/user',[UserController::class,'getUser']);
route::get('/userdetails/{name}',[UserController::class,'aboutUser']);
route::view('/about-login','admin.index');
route::view('/user-form','user-form');
Route::post('/add-student', [StudentController::class, 'addStudent']);

Route::controller(StudentController::class)->group(function()
{

Route::get('show','show');
Route::get('add','add');
Route::get('delete','delete');
Route::get('about/{name}/','about');

});

Route::view('mdlware/','mdlware');

Route::view('login', 'admin.index');

Route::post('login', [UserController::class, 'login']);

Route::view('profile', 'admin.profile');

Route::get('/admin/logout', [UserController::class, 'logout']);

Route::get('search', [StudentController::class,'search']);
