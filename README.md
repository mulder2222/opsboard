# opsboard

Operations dashboard for job failures, webhook delivery visibility, retries, and maintainable internal tooling.

## Overview

`opsboard` is a full-stack internal operations dashboard for teams that need visibility into asynchronous workflows, failed jobs, outbound webhook deliveries, and manual recovery actions.

The point of this project is not flashy frontend work. The point is to show pragmatic full-stack engineering around real operational problems.

## Problem

Many product teams rely on queues, webhooks, background jobs, and admin actions, but their internal tooling is usually weak:

- failures are hard to inspect
- retries are inconsistent
- support teams lack visibility
- recovery actions are poorly audited

This project is meant to show how a maintainable internal tool can be structured around those operational needs.

## Product Goals

- dashboard for queue and webhook health
- visibility into failed processes
- safe retry actions
- searchable operational history
- clear permission boundaries
- backend-first design with a clean UI layer

## Stack

- Laravel backend target
- Blade or Inertia frontend target
- Tailwind CSS
- PostgreSQL or MySQL
- Redis
- Docker for local setup
- PHPUnit or Pest for tests
- GitHub Actions for CI

## Core Screens

- login
- dashboard overview
- failed jobs list
- webhook delivery log
- retry action log
- workflow health summary

## Architecture

The architecture is intentionally split between read-heavy operational views and write actions:

- `app/Application`: use cases and operational actions
- `app/Domain`: policies and business rules around retries and audits
- `app/Infrastructure`: persistence, queues, and external integrations
- `app/Http`: controllers, requests, resources, or view models
- `resources`: frontend pages and components

The frontend should remain a thin operational interface over explicit backend services.

## Design Principles

- operational data should be queryable without leaking infrastructure details everywhere
- manual retry actions must be auditable
- dashboards should use dedicated read models or query services
- authorization is part of the design, not an afterthought
- internal tools still deserve clean code and clear UX

## Example Features

### Failed job inspection

- view job name, queue, payload summary, first failure time, latest error

### Webhook delivery visibility

- see pending, delivered, and failed deliveries
- inspect attempts and last error
- retry failed deliveries safely

### Audit trail

- record who triggered manual retries
- record when an action was taken and against which subject

## Folder Structure

```text
app/
  Application/
    Dashboard/
    Jobs/
    Webhooks/
    Auditing/
  Domain/
    Operations/
    Webhooks/
    Shared/
  Http/
    Controllers/
    Requests/
    Resources/
    ViewModels/
  Infrastructure/
    Persistence/
    Queues/
    Webhooks/
resources/
  views/
  css/
  js/
docs/
  adr/
tests/
  Feature/
  Unit/
  Integration/
```

## UI Direction

The UI should feel like serious internal software:

- fast scanning
- strong status hierarchy
- useful filtering
- clear empty and failure states
- no generic SaaS-dribbble fluff

## Documentation

- Architecture notes: [docs/architecture.md](C:/Users/mulde/Documents/Github/opsboard/docs/architecture.md)
- Screen map: [docs/screen-map.md](C:/Users/mulde/Documents/Github/opsboard/docs/screen-map.md)
- API and action plan: [docs/action-contracts.md](C:/Users/mulde/Documents/Github/opsboard/docs/action-contracts.md)
- ADRs: [docs/adr/0001-read-models-for-dashboard.md](C:/Users/mulde/Documents/Github/opsboard/docs/adr/0001-read-models-for-dashboard.md)
- GitHub issue backlog: [docs/github-issues-backlog.md](C:/Users/mulde/Documents/Github/opsboard/docs/github-issues-backlog.md)

## Tradeoffs

- internal-tool clarity over flashy frontend patterns
- explicit read services over query logic scattered in controllers
- safe retries over one-click magic
- enough UI polish to feel credible, without turning this into a design exercise

## Future Improvements

- screenshots and demo GIF
- role-based access control
- metrics cards backed by real read models
- queue and webhook filtering
- retry throttling
- CI with tests and static checks
