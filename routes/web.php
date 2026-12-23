<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/menu' , [MenuController::class, 'index']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menus', AdminMenuController::class)
        ->except(['show']);
});

Route::get('/login', function () {
    return view('pages.login');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.process');