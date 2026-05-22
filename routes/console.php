<?php

use App\Services\AiAgentService;
use App\Services\AutomationService;
use App\Services\DealFollowUpService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => app(DealFollowUpService::class)->processDue())->hourly();
Schedule::call(fn () => app(AutomationService::class)->processAll())->dailyAt('08:00');
Schedule::call(fn () => app(AiAgentService::class)->generateDaily())->dailyAt('07:00');
