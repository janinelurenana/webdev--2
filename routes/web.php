<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*Blog Controller*/
Route::get('blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('blogs/create', [BlogController::class, 'create'])->name('blog.create');
Route::post('blogs/store', [BlogController::class, 'store'])->name('blog.store');

/*User Controller*/
Route::get('users/create', [UserController::class, 'index'])->name('user.index');
Route::post('users/store', [UserController::class, 'store'])->name('user.store');

/*Trash Controller*/
Route::get('trash', [TrashController::class, 'index'])->name('trash.index');

