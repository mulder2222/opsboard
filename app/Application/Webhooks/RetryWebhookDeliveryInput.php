<?php

namespace App\Application\Webhooks;

final class RetryWebhookDeliveryInput
{
    public function __construct(
        public readonly string $deliveryId,
        public readonly string $reason,
        public readonly string $actorId,
    ) {
    }
}
