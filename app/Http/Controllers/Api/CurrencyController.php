<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Support\Facades\Cache;

class CurrencyController extends Controller
{
    public function index()
    {
        return Cache::remember('api.currencies.active', now()->addHour(), function () {
            return Currency::where('is_active', true)
                ->orderBy('code')
                ->get();
        });
    }
}
