<?php

namespace App\Filament\Resources\ExchangeRates\Pages;

use App\Filament\Resources\ExchangeRates\ExchangeRateResource;
use App\Services\ExchangeRateService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExchangeRates extends ListRecords
{
    protected static string $resource = ExchangeRateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync')
                ->label('Sync Rates')
                ->action(function () {
                    app(ExchangeRateService::class)->syncLatestRates();
                })
                ->successNotificationTitle('Rates synced successfully'),

            CreateAction::make(),
        ];
    }
}
