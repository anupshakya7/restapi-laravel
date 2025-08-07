<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('v1/posts',[PostController::class,'index'])->name('post.index');
Route::post('v1/posts',[PostController::class,'store'])->name('post.store');
Route::get('v1/posts/{post}',[PostController::class,'show'])->name('post.show');
Route::put('v1/posts/{post}',[PostController::class,'update'])->name('post.update');
Route::delete('v1/posts/{post}',[PostController::class,'destroy'])->name('post.destroy');
