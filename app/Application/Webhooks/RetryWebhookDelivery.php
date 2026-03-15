<?php

namespace App\Application\Webhooks;

final class RetryWebhookDelivery
{
    public function handle(RetryWebhookDeliveryInput $input): array
    {
        return [
            'delivery_id' => $input->deliveryId,
            'status' => 'retry_queued',
        ];
    }
}
