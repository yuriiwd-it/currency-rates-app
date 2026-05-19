<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use App\Http\Requests\ExchangeRateFilterRequest;
use Illuminate\Support\Facades\Cache;

class ExchangeRateController extends Controller
{
    public function index(ExchangeRateFilterRequest $request)
    {
        $currencyId = $request->get('currency_id');
        $days = (int) $request->get('days', 3);

        $query = ExchangeRate::with('currency')
            ->orderBy('rate_date');

        if ($currencyId) {
            $query->where('currency_id', $currencyId);
        }

        if ($days > 0) {
            $query->where(
                'rate_date',
                '>=',
                now()->subDays($days)->toDateString()
            );
        }

        $cacheKey = "api.exchange_rates.currency_{$currencyId}.days_{$days}";

        $data = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($query) {
            return $query->get();
        });

        return response()->json($data);
    }
}
