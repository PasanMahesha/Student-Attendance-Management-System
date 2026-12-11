<?php

use App\Models\Attendance;
use App\Models\Payment;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('sms:prune-records', function () {
    $months = (int) config('sms.retention_months');

    if ($months <= 0) {
        $this->info('Record retention is disabled (RECORD_RETENTION_MONTHS=0). Nothing deleted.');

        return;
    }

    $cutoff = today()->startOfMonth()->subMonthsNoOverflow($months - 1);

    $attendance = Attendance::where('date', '<', $cutoff->toDateString())->delete();
    $payments = Payment::where('month', '<', Payment::monthOf($cutoff))->delete();

    $this->info("Deleted {$attendance} attendance and {$payments} payment records older than {$cutoff->format('d M Y')}.");
})->purpose('Delete attendance and payment records older than RECORD_RETENTION_MONTHS');

Schedule::command('sms:prune-records')->dailyAt('01:00');

// Sends queued emails. Lets shared hosting run everything from a single
// `php artisan schedule:run` cron entry without a long-running worker.
Schedule::command('queue:work --stop-when-empty --tries=3 --max-time=50')
    ->everyMinute()
    ->withoutOverlapping();
