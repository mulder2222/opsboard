<?php

namespace Tests\Feature;

use App\Application\Webhooks\RetryWebhookDelivery;
use App\Application\Webhooks\RetryWebhookDeliveryInput;

final class RetryWebhookDeliveryTest
{
    public function testRetryActionReturnsQueuedStatus(): void
    {
        $action = new RetryWebhookDelivery();
        $result = $action->handle(new RetryWebhookDeliveryInput(
            deliveryId: 'wh-1',
            reason: 'Manual retry after endpoint recovery',
            actorId: 'user-1',
        ));

        assert($result['status'] === 'retry_queued');
    }
}
