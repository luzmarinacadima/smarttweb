<?php
// File: routes/console.php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Programar el comando para finalizar turnos abandonados cada minuto
Schedule::command('turnos:finalizar-abandonados')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
