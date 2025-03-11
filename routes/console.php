<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Schedule::call('App\Http\Controllers\Api\NotificationController@notify')->dailyAt('14:00');
