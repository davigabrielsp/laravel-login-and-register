<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware("auth")->group(function(){
    Route::get('admin/', function(){
        return 'area administrativa';
    })->name('admin.index');
});

Route::get('login', [LoginController::class, 'login'])->name('login.index');
Route::post('login', [LoginController::class, 'login_post'])->name('login.post');
Route::get('register', [LoginController::class, 'register'])->name('login.register');
Route::post('register', [LoginController::class, 'register_post'])->name('login.register.post');

