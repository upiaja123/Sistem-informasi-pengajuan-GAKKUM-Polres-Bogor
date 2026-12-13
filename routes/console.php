<?php

use App\Jobs\PurgeExpiredApplicantDocumentsJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new PurgeExpiredApplicantDocumentsJob())->daily();
Schedule::command('queue:work --stop-when-empty --queue=default')
    ->everyMinute()
    ->withoutOverlapping();
