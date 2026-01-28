<?php

use Illuminate\Support\Facades\Route;

route::view('/', 'index')->name('index');
Route::view('/about', 'about')->name('about');
Route::view('/service', 'service')->name('service');
Route::view('/contact', 'contact')->name('contact');
// route::get();
// Route::post();
// Route::put();
// Route::delete();
// Route::patch();
