# Screen Map

## Login

Simple authenticated entry point for operations users.

## Dashboard

Cards and summaries for:

- failed jobs count
- pending webhook deliveries
- failed webhook deliveries
- retries performed today

## Failed Jobs

Table columns:

- job name
- queue
- first failed at
- latest error summary
- retry action

## Webhook Deliveries

Table columns:

- delivery id
- order or subject id
- target
- status
- attempts
- delivered at
- last error

## Audit Log

Table columns:

- actor
- action
- subject
- timestamp

## Workflow Health

Optional page for surfacing counts by workflow state or stuck items.
