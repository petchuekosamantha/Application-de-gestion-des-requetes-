<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\UseHistoryController;
use App\Models\UserHistory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RequestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [LoginController::class, 'login']);
Route::post('login' , [LoginController::class, 'store'])->name('do_login');

Route::get('/dashboard', function () {
    return view('layouts.app');

})->name('dashboard');

//Route::get('/accueil' , function() {
//return view('accueil.accueil');
//})->name('accueil');

Route::get('historique-login', function(){
    return view('users-history', [
        'usersHistories'=> UserHistory::getPaginated(2)  
    ]);
})->name('historic-login');

//Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
//Route::post('/register', [RegisterController::class, 'register'])->name('doRegister');
Route::get('logout', [LogoutController::class, 'logout'])->name('logout');

//Route::get('/users-history', [UseHistoryController::class, 'index'])->name('index');

//Route::get('/requete' ,  function (){
    //return view('requete');
//});
Route::get('/users', [UserController::class, 'index'])->name('users');
Route::get('index', function()
{
    return view('dashboard.users.index');
})->name('Index');
Route::middleware(['auth'])->group(function(){
    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create' , [RequestController::class, 'create'])->name('requests.create');
    Route::post('/requests' , [RequestController::class, 'store'])->name('requests.store');
});
// Route::middleware(['auth'])->group(function(){
//     route::get('/chat/{request}', [ChatController::class, 'show'])->name('chat_show');
//     route::post('/chat/{request}', [ChatController::class, 'send'])->name('chat_send');
// });
