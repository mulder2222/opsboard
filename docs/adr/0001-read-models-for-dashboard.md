# ADR 0001: Use Dedicated Read Models For Dashboard Pages

## Status

Accepted

## Context

Operational dashboards often become slow and messy because controllers query raw infrastructure tables directly and mix formatting logic with business concerns.

## Decision

This project will prefer dedicated read models or query services for dashboard pages and operational tables.

## Consequences

Positive:

- easier page composition
- clearer separation between reads and actions
- easier testing of dashboard behavior

Negative:

- more application-layer code
- more explicit mapping between persistence and UI

This tradeoff is intentional because internal tools become harder to evolve when reads and actions are tightly coupled.
