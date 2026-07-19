<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\NotificationService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('agc:process-notifications', function (NotificationService $notificationService) {
    $count = $notificationService->processQueued();
    $this->info("Processed {$count} queued notifications.");
})->purpose('Process queued AGC shipment notifications');
