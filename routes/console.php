<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('auth:clear-resets')->everyFifteenMinutes();

Schedule::command('activitylog:clean --force')->daily();
Schedule::command('orders:cancel-unpaid')->hourly();

Schedule::call(function () {
    DB::table('notifications')
        ->where('created_at', '<', now()->subDays(30))
        ->delete();
})->daily();

Schedule::call(function () {
    DB::table('cart_items')
        ->where('created_at', '<', now()->subDays(7))
        ->delete();
})->daily();