<?php

declare(strict_types=1);

namespace IWD\NotificationSdk;

final readonly class EmailConsent
{
    /** @param list<array{event:string,source:string,occurredAt:string}> $history */
    public function __construct(
        public string $purpose,
        public string $source,
        public string $consentedAt,
        public ?string $revokedAt,
        public bool $active,
        public array $history,
    ) {
    }
}
