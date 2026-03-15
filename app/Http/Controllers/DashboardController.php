<?php

namespace App\Http\Controllers;

use App\Application\Dashboard\GetDashboardMetrics;

final class DashboardController
{
    public function __invoke(GetDashboardMetrics $metrics): array
    {
        return [
            'data' => $metrics->handle(),
        ];
    }
}
