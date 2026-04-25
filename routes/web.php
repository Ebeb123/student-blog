<?php
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsAdmin;

Route::get('/', function () {
    return view('home');
})->name('home');

// Resourceful routes (index, create, store, etc.)
Route::resource('posts', PostController::class);

// Protected route example
Route::get('/admin/dashboard', function () {
    return "Welcome, Admin!";
})->middleware(EnsureUserIsAdmin::class);

