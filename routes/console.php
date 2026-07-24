<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Tâches planifiées — Purge automatique pour éviter la saturation
|--------------------------------------------------------------------------
| Ces tâches empêchent les tables système / journaux de grossir
| indéfiniment. Durées de rétention configurables via le .env.
|
| Prérequis serveur (cron, une seule ligne) :
|   * * * * * cd /chemin/projet && php artisan schedule:run >> /dev/null 2>&1
*/

// --- Journal d'activité : on garde N jours (par défaut 365) ---
Schedule::call(function () {
    $days = (int) env('ACTIVITY_LOG_RETENTION_DAYS', 365);

    do {
        $deleted = DB::table('activity_logs')
            ->where('created_at', '<', now()->subDays($days))
            ->limit(5000)
            ->delete();
    } while ($deleted > 0);
})->dailyAt('02:00')->name('prune-activity-logs')->withoutOverlapping();

// --- Notifications lues : supprimées après N jours (par défaut 90) ---
Schedule::call(function () {
    $days = (int) env('NOTIFICATIONS_READ_RETENTION_DAYS', 90);

    do {
        $deleted = DB::table('notifications')
            ->whereNotNull('read_at')
            ->where('read_at', '<', now()->subDays($days))
            ->limit(5000)
            ->delete();
    } while ($deleted > 0);
})->dailyAt('02:10')->name('prune-read-notifications')->withoutOverlapping();

// --- Notifications non lues très anciennes : garde-fou (par défaut 365 jours) ---
Schedule::call(function () {
    $days = (int) env('NOTIFICATIONS_UNREAD_RETENTION_DAYS', 365);

    do {
        $deleted = DB::table('notifications')
            ->whereNull('read_at')
            ->where('created_at', '<', now()->subDays($days))
            ->limit(5000)
            ->delete();
    } while ($deleted > 0);
})->dailyAt('02:15')->name('prune-stale-notifications')->withoutOverlapping();

// --- Tables système Laravel ---
// Jetons de réinitialisation de mot de passe expirés.
Schedule::command('auth:clear-resets')->daily();

// Lots de jobs terminés (> 48h) et jobs échoués (> 14 jours).
Schedule::command('queue:prune-batches --hours=48 --unfinished=72')->daily();
Schedule::command('queue:prune-failed --hours=336')->daily();
