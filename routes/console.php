<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use App\Jobs\SendUpcomingTasksNotifications;
use Illuminate\Support\Facades\Schedule;

// شغّلي الـ Job كل دقيقة للتجربة
Schedule::job(new SendUpcomingTasksNotifications)->everyMinute();

// خليه inspire بدون schedule
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
