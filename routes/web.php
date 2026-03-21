<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('login', [LoginController::class, 'login'])->name('login');
Route::post('login', [LoginController::class, 'store'])->name('do_login');

Route::get('/dashboard', function () {
    return view('dashboard');

})->name('dashboard');
Route::get('/admin/dashboard', function(){
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth');

Route::get('/user/dashboard', function(){
    return view('user.dashboard');
})->name('user.dashboard')->middleware('auth');


Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
// Route::put('/requests/{id}', [RequestController::class, 'update'])->name('requests.update');
Route::post('/requests/store', [RequestController::class, 'store'])->name('request.store');
// });
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::get('/api/users', [UserController::class, 'list']);
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');

Route::middleware(['auth'])->group(function(){
    Route::get('/chat', [MessageController::class,'index'])->name('chat.index');
    Route::get('/chat/{id}', [MessageController::class,'show'])->name('chat.show');
    Route::post('/chat/send', [MessageController::class, 'store'])->name(name: 'chat.send');

});
Route::resource('applications', ApplicationController::class)->except(['show']);

// formulaire du mot passe oublie
Route::get('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.request');
// envoie du lien
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.email');
// formulaire de reset
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->middleware('guest')->name('password.reset');
// enregistrement du nouveau password
Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('guest')->name('password.update');
