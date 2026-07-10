<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/mobile-power', 'mobile-power')->name('mobile-power');

Route::view('/dc-ecosystem', 'dc-ecosystem')->name('dc-ecosystem');

Route::view('/product', 'product')->name('product');

Route::view('/contact', 'contact')->name('contact');