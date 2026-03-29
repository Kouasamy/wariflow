<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Notification quotidienne pour les essais gratuits expirés
Illuminate\Support\Facades\Schedule::command('wariflow:notify-trial-expiry')->daily();
