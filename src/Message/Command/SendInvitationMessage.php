<?php

declare(strict_types=1);

namespace IWD\NotificationSdk\Message\Command;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage(
    transport: 'notification-commands-transport',
    serializedTypeName: 'notification.command.sendInvitation',
)]
final readonly class SendInvitationMessage
{
    public function __construct(
        public string $integrationSystemCode,
        public string $reference,
        public string $email,
        public ?string $source,
        public ?string $consentedAt,
        public string $code,
        public string $description,
        public ?int $userId,
        public string $appUrl,
        public string $appName,
        public string $buttonUrl,
        public string $unsubscribeBaseUrl,
        public string $purpose = 'promotion',
        public bool $emailVerified = false,
    ) {
    }
}
