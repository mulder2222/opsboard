# GitHub Issues Backlog

## High Priority

### Add Laravel application bootstrap

Create the actual Laravel application base and wire the folder structure into framework conventions.

### Add authenticated dashboard shell

Create a base layout, login flow, and navigation for the internal dashboard.

### Build failed jobs read model

Expose failed jobs in a dedicated query service or read model rather than loading queue internals directly in controllers.

### Build webhook delivery read model

Expose delivery status, attempts, last error, and timestamps for operational visibility.

### Add retry action with audit logging

Implement a retry action for failed webhook deliveries and record who triggered it and why.

## Medium Priority

### Add workflow health summary cards

Create dashboard summary metrics for failed jobs, failed deliveries, pending deliveries, and recent retries.

### Add filtering for operational tables

Support filtering by status, queue, date range, and subject id.

### Add authorization boundaries

Ensure only authorized internal users can access operations pages or perform retry actions.

## Lower Priority

### Add screenshots and demo assets

Capture the dashboard once basic screens exist so the repo presents well publicly.
