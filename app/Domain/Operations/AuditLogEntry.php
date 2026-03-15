<?php

namespace App\Domain\Operations;

final class AuditLogEntry
{
    public function __construct(
        public readonly string $actorId,
        public readonly string $action,
        public readonly string $subjectType,
        public readonly string $subjectId,
        public readonly string $reason,
    ) {
    }
}
