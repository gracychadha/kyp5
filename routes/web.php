<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('website.pages.welcome');
})->name('home');
Route::get('/about-us', function () {
    return view('website.pages.about-us');
})->name('about-us');
Route::get('/contact-us' , function(){
    return view('website.pages.contact-us');
})->name('contact-us');
Route::get('/our-blogs' , function(){
    return view('website.pages.our-blogs');
})->name('our-blogs');