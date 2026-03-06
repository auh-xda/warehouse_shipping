<?php

use Illuminate\Support\Facades\Route;


Route::prefix('parcel')->group(function () {
    Route::get('/list', [\App\Http\Controllers\ParcelController::class, 'parcels']);
    Route::post('/create', [\App\Http\Controllers\ParcelController::class, 'createParcel']);
    Route::post('/update/{id}', [\App\Http\Controllers\ParcelController::class, 'updateParcel']);
    Route::get('/info/{id}', [\App\Http\Controllers\ParcelController::class, 'parcelInfo']);
    Route::delete('/{id}', [\App\Http\Controllers\ParcelController::class, 'deleteParcel']);
    Route::post('/state-change/{id}/{stateToChange}', [\App\Http\Controllers\ParcelController::class, 'changeParcelState']);
});


Route::fallback(function () {
    dd("404 Not Found");
});













































Route::fallback(function () {
    return view('welcome');
});

Route::any('create-checkout', [PaymentController::class, 'askForCheckout']);

Route::any('last-checkout-id', [PaymentController::class, 'askForCheckout']);

Route::any('paymentCallback', [PaymentController::class, 'callbackHandler']);



//as customer name, total amount, and current state.
