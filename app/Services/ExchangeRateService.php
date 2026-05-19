<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\ExchangeRate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ExchangeRateService
{
    public function syncLatestRates(): void
    {
        $this->syncRatesByDate(Carbon::today());
        Cache::forget('api.currencies.active');
    }

    public function syncLastDays(int $days = 14): void
    {
        for ($i = 0; $i < $days; $i++) {

            $date = Carbon::today()->subDays($i);

            $this->syncRatesByDate($date);
        }
    }

    public function syncRatesByDate(Carbon $date): void
    {
        $response = Http::timeout(15)
            ->get(config('services.exchange_rate.url') . '/' . $date->format('Y-m-d'), [
                'base' => 'USD',
                'symbols' => Currency::where('is_active', true)
                    ->where('code', '!=', 'USD')
                    ->pluck('code')
                    ->implode(','),
            ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to fetch exchange rates');
        }

        $data = $response->json();

        if (!isset($data['rates'])) {
            throw new \Exception('Invalid API response');
        }

        $baseCurrency = Currency::where('code', 'USD')
            ->where('is_active', true)
            ->first();

        if ($baseCurrency) {
            ExchangeRate::updateOrCreate(
                [
                    'currency_id' => $baseCurrency->id,
                    'rate_date' => $date->toDateString(),
                ],
                [
                    'rate' => 1,
                ]
            );
        }

        foreach ($data['rates'] as $currencyCode => $rate) {

            $currency = Currency::where('code', $currencyCode)
                ->where('is_active', true)
                ->first();

            if (!$currency) {
                continue;
            }

            ExchangeRate::updateOrCreate(
                [
                    'currency_id' => $currency->id,
                    'rate_date' => $date->toDateString(),
                ],
                [
                    'rate' => $rate,
                ]
            );
        }
    }
}
