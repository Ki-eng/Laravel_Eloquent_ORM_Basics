<?php
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::resource('/student',StudentController::class);

Route::resource('/user',UserController::class);

// Route::get('/', function () {
//     return view('welcome');
// });
