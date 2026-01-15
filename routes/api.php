<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VideoPostController;
use Illuminate\Support\Facades\Route;

Route::middleware( 'api' )->group( function () {
    Route::post( '/register', [ AuthController::class, 'register' ] );
    Route::post( '/login', [ AuthController::class, 'login' ] );
    Route::get( '/news/{news}', [ NewsController::class, 'show' ] );
    Route::post( '/news', [ NewsController::class, 'store' ] );
    Route::get( '/video-post/{videoPost}', [ VideoPostController::class, 'show' ] );
    Route::post( '/video-post', [ VideoPostController::class, 'store' ] );
} );


Route::middleware( 'auth:sanctum' )->group( function () {
    Route::apiResource( 'comment', CommentController::class );
    Route::post( '/logout', [ AuthController::class, 'logout' ] );
} );
