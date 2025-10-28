<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Task Scheduling
|--------------------------------------------------------------------------
|
| Here you may define all of your scheduled tasks. These tasks will be
| executed according to the schedule defined below.
|
*/

// Sincronización de productos Shopify cada 5 minutos
Schedule::command('sync:shopify')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->onOneServer()
    ->appendOutputTo(storage_path('logs/shopify-sync.log'));

// Limpieza de logs de matches antiguos diariamente
Schedule::command('matches:cleanup')
    ->daily()
    ->description('Limpia logs de matches antiguos (>30 días)');

