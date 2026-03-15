# Action Contracts

## Retry Failed Job

### Input

```json
{
  "job_id": "job-123",
  "reason": "Manual retry after issue resolution"
}
```

### Success

```json
{
  "data": {
    "job_id": "job-123",
    "status": "queued_for_retry"
  }
}
```

## Retry Webhook Delivery

### Input

```json
{
  "delivery_id": "wh-123",
  "reason": "Destination endpoint recovered"
}
```

### Success

```json
{
  "data": {
    "delivery_id": "wh-123",
    "status": "retry_queued"
  }
}
```

## Error Shape

```json
{
  "error": {
    "code": "action_not_allowed",
    "message": "This delivery cannot be retried in its current state.",
    "details": {
      "delivery_id": "wh-123",
      "status": "pending"
    }
  }
}
```
