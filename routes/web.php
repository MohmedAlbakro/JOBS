<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserContrloller;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SessionContrloller;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;


Route::get('jobs',[JobController::class,'index']);
Route::get('search', SearchController::class);
Route::get('tags/{tag:name}', TagController::class);
Route::get('create-job', [JobController::class,'create'])->middleware('auth');
Route::post('jobs', [JobController::class,'store'])->middleware('auth');


Route::middleware('guest')->group(function (){
    Route::get('register',[RegisteredUserContrloller::class,'register']);
    Route::post('register',[RegisteredUserContrloller::class,'store']);
    Route::get('login',[SessionContrloller::class,'create'])->name('login');
    Route::post('login',[SessionContrloller::class,'store']);
});
Route::delete('logout',[SessionContrloller::class,'destroy'])->middleware('auth');
