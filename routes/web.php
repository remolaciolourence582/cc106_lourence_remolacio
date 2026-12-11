<?php

use App\Http\Controllers\UserController; 
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('users', UserController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::livewire('/blog', 'blog-posts')->middleware('auth')->name('blog.index');