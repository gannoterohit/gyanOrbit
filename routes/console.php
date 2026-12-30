<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| GyanOrbit — Live Server Cron Job Setup (IMPORTANT — Save / Do Not Delete)
|--------------------------------------------------------------------------
|
| On your LIVE server (cPanel -> Cron Jobs  OR  Linux SSH `crontab -e`),
| add ONLY this ONE line so ALL scheduled tasks below run automatically:
|
|   * * * * * cd /path/to/gyanorbit && php artisan schedule:run >> /dev/null 2>&1
|
| On cPanel Cron Jobs UI:
|   Common Settings: Once Per Minute (* * * * *)
|   Command: cd /home/USERNAME/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
|
| Useful manual test commands:
|   php artisan schedule:list            -> Show all scheduled jobs & next run time
|   php artisan schedule:run             -> Run due jobs immediately
|   php artisan posts:publish-scheduled  -> Publish scheduled articles now
|   php artisan gyanorbit:backup         -> Take SQL database backup now
|   php artisan gyanorbit:check-broken-links -> Scan articles for broken URLs
|
| Note: Also see LIVE_DEPLOY_GUIDE.md in project root for full live checklist.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 1. Every minute: auto-publish articles whose scheduled_at time has arrived
Schedule::command('posts:publish-scheduled')->everyMinute();

// 2. Daily at 02:30 AM: create automatic database SQL backup
Schedule::command('gyanorbit:backup')->dailyAt('02:30');

// 3. Weekly (Sunday 00:00): scan all published articles for broken links (/admin/seo-health)
Schedule::command('gyanorbit:check-broken-links')->weekly();
