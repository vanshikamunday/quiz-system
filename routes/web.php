<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin-login', function () {
    return view('admin-login');
})->name('admin.login.form');

Route::post('/admin-login', [AdminController::class, 'login'])
    ->name('admin.login');

Route::get('/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');
Route::get('admin-categories',[AdminController::class,'categories'])->name('categories');
Route::get('admin-logout',[AdminController::class,'logout'])->name('logout');
Route::post('add-caregory',[AdminController::class,'addCategory'])->name('addcategory');

