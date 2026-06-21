<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\InstagramController;

Route::get('/', function () {
    $instagramPosts = (new \App\Services\InstagramService)->getPosts(12);
    return view('header.header', compact('instagramPosts'));
});

// Instagram OAuth
Route::get('/instagram/connect', [InstagramController::class, 'redirectToInstagram'])->name('instagram.connect');
Route::get('/instagram-auth-success', [InstagramController::class, 'authSuccess'])->name('instagram-auth-success');
Route::get('/instagram-auth-failure', [InstagramController::class, 'authFailure'])->name('instagram-auth-failure');


