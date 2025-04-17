<?php

declare(strict_types=1);

use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Laravel\Passport\Console\PurgeCommand as PassportPurgeCommand;
use Laravel\Telescope\Console\PruneCommand as TelescopePruneCommand;
use Spatie\Health\Commands\RunHealthChecksCommand;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

/**
 * Display an inspiring quote in the console.
 *
 * @return void
 */
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Listen for queue events and process them.
 *
 * @return void
 */
Artisan::command('queue:listen', function () {
    $this->info('Listening for queue events...');

    // Log that the queue listener has started
    Log::info('Queue listener started');
})->purpose('Listen for and process queue events');

/**
 * Define the application's scheduled tasks.
 *
 * In Laravel 12, we use the app()->booted() callback to register scheduled tasks
 * and get the Schedule instance from the container.
 */
app()->booted(function () {
    $schedule = app(Schedule::class);

    // Purge expired Passport tokens hourly
    $schedule->command('passport:purge')
        ->hourly()
        ->description('Purge expired OAuth tokens')
        ->appendOutputTo(storage_path('logs/passport-purge.log'));

    // Prune old Telescope entries daily
    $schedule->command('telescope:prune --hours=48')
        ->daily()
        ->description('Prune old Telescope entries')
        ->appendOutputTo(storage_path('logs/telescope-prune.log'));

    /**
     * Run application health checks every minute.
     *
     * This uses Spatie's Health package to monitor various aspects of the application.
     * Results are stored and can be viewed through the health dashboard.
     *
     * @see \Spatie\Health\Commands\RunHealthChecksCommand
     * @see https://spatie.be/docs/laravel-health
     */
    $schedule->command(RunHealthChecksCommand::class)
        ->everyMinute()
        ->withoutOverlapping()
        ->runInBackground()
        ->description('Run application health checks')
        ->appendOutputTo(storage_path('logs/health-checks.log'))
        ->onFailure(function () {
            Log::error('Health checks failed to run');
        });
});
