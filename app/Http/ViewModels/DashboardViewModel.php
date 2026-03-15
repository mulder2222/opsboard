<?php

namespace App\Http\ViewModels;

final class DashboardViewModel
{
    /**
     * @param array<string, int> $metrics
     * @return array<string, mixed>
     */
    public static function fromMetrics(array $metrics): array
    {
        return [
            'cards' => [
                ['key' => 'failed_jobs', 'label' => 'Failed Jobs', 'value' => $metrics['failed_jobs'] ?? 0],
                ['key' => 'pending_deliveries', 'label' => 'Pending Deliveries', 'value' => $metrics['pending_deliveries'] ?? 0],
                ['key' => 'failed_deliveries', 'label' => 'Failed Deliveries', 'value' => $metrics['failed_deliveries'] ?? 0],
                ['key' => 'retries_today', 'label' => 'Retries Today', 'value' => $metrics['retries_today'] ?? 0],
            ],
        ];
    }
}
