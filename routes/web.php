<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('pages', PageController::class);
    Route::get('/pages/{page:slug}/view', [PageController::class, 'viewPage'])->name('pages.view');
    Route::post('/pages/{page:slug}/unlock', [PageController::class, 'unlock'])->name('pages.unlock');
});
