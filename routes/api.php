<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web_MarketDataController;

/*
|--------------------------------------------------------------------------
| API Routes (gabung_siap)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// API Web Diskoperindag
Route::get('/market-prices', [Web_MarketDataController::class, 'averagePricePerItem']);
Route::get('/market-data', [Web_MarketDataController::class, 'pricePerMarket']);
