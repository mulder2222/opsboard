<?php

namespace App\Http\Controllers;

use App\Application\Webhooks\RetryWebhookDelivery;
use App\Application\Webhooks\RetryWebhookDeliveryInput;

final class WebhookDeliveryController
{
    public function index(): array
    {
        return [
            'data' => [],
        ];
    }

    public function retry(string $deliveryId): array
    {
        $action = new RetryWebhookDelivery();

        return [
            'data' => $action->handle(new RetryWebhookDeliveryInput(
                deliveryId: $deliveryId,
                reason: 'Manual retry',
                actorId: 'user-1',
            )),
        ];
    }
}
