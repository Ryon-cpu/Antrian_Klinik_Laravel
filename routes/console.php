<?php

use App\Models\ClinicEvent;
use App\Models\PracticeSession;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function (): void {
    PracticeSession::query()->firstOrCreate(
        ['session_date' => today()->toDateString()],
        ['is_open' => false],
    );
})->dailyAt('00:00')->name('clinic:prepare-practice-session')->withoutOverlapping();

Schedule::call(function (): void {
    ClinicEvent::query()->where('created_at', '<', now()->subDays(7))->delete();
})->dailyAt('00:10')->name('clinic:prune-events')->withoutOverlapping();
