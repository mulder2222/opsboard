<?php

namespace App\Application\Dashboard;

final class GetDashboardMetrics
{
    /**
     * @return array<string, int>
     */
    public function handle(): array
    {
        return [
            'failed_jobs' => 0,
            'pending_deliveries' => 0,
            'failed_deliveries' => 0,
            'retries_today' => 0,
        ];
    }
}
