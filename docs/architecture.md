# Architecture Notes

## Goal

Build an internal operations dashboard that remains maintainable even as operational complexity grows.

## Main Concerns

- read-heavy dashboard queries
- manual recovery actions
- auditability
- authorization

## Architectural Split

### Read Model Layer

Dashboard pages should prefer dedicated query services or read models rather than loading raw database models directly in controllers.

### Action Layer

Manual operations such as retries should go through explicit application actions with audit logging.

### Audit Layer

Every manual retry should record:

- actor id
- action name
- subject type
- subject id
- timestamp

## Why This Matters

Internal tooling often rots because it is treated as "just admin screens". This repo is designed to show the opposite: operational tooling still deserves structure and discipline.
