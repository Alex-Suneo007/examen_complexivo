<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\SubastaController;
use App\Http\Controllers\OfertaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class,'showRegister'])->middleware('guest');
Route::post('/register', [AuthController::class,'register']);

Route::get('/login', [AuthController::class,'showLogin'])->middleware('guest');
Route::post('/login', [AuthController::class,'login']);

Route::get('/logout', [AuthController::class,'logout'])->middleware('auth');


Route::middleware('auth')->group(function(){

    Route::get('/lotes/create', function(){
        return view('lotes.create');
    });
    Route::post('/lotes', [LoteController::class,'store']);

    Route::get('/subastas', [SubastaController::class,'index']);
    Route::get('/subastas/create', [SubastaController::class,'create']);
    Route::post('/subastas', [SubastaController::class,'store']);
    Route::get('/subastas/{id}', [SubastaController::class,'show']);

    Route::post('/subastas/{id}/ofertas', [OfertaController::class,'store']);
});
