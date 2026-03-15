<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WebhookDeliveryController;

return [
    ['method' => 'GET', 'uri' => '/dashboard', 'action' => DashboardController::class],
    ['method' => 'GET', 'uri' => '/webhook-deliveries', 'action' => [WebhookDeliveryController::class, 'index']],
    ['method' => 'POST', 'uri' => '/webhook-deliveries/{delivery}/retry', 'action' => [WebhookDeliveryController::class, 'retry']],
];
