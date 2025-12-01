<?php
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/lotes', [LoteController::class, 'store']);
    
    Route::post('/subastas', [SubastaController::class, 'store']);
    Route::get('/subastas/{id}', [SubastaController::class, 'show']);

    Route::post('/subastas/{id}/ofertas', [OfertaController::class, 'store']);
});
