<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\ExchangeRateController;

Route::get('/currencies', [CurrencyController::class, 'index']);

Route::get('/exchange-rates', [ExchangeRateController::class, 'index']);