<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('cctv:analyze')
    ->everyFifteenMinutes()
    ->timezone('Asia/Jakarta')
    ->when(fn (): bool => (bool) config('services.gemini.cctv_auto_enabled', false))
    ->onOneServer()
    ->withoutOverlapping(60)
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/cctv-analysis.log'))
    ->onFailure(function (): void {
        Log::error('[cctv:analyze] Analisis CCTV terjadwal gagal. Periksa cctv-analysis.log.');
    });
