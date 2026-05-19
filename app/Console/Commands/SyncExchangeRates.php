<?php

namespace App\Console\Commands;

use App\Services\ExchangeRateService;
use Illuminate\Console\Command;

class SyncExchangeRates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exchange-rates:sync {--days=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync exchange rates from external API';

    /**
     * Execute the console command.
     */

    public function handle(ExchangeRateService $service): int
    {
        $days = (int) $this->option('days');

        $service->syncLastDays($days);

        $this->info("Exchange rates synced for {$days} day(s).");

        return self::SUCCESS;
    }
}
