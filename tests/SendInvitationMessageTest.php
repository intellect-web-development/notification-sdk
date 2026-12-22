<?php

declare(strict_types=1);

namespace IWD\NotificationSdk\Tests;

use IWD\NotificationSdk\Message\Command\SendInvitationMessage;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Symfony\Component\Messenger\Attribute\AsMessage;

final class SendInvitationMessageTest extends TestCase
{
    public function testInvitationContract(): void
    {
        $message = new SendInvitationMessage(
            integrationSystemCode: 'trainer',
            reference: 'batch-1-row-1',
            email: 'user@example.invalid',
            source: null,
            consentedAt: null,
            code: 'CODE',
            description: '10 минут',
            userId: null,
            appUrl: 'https://example.invalid',
            appName: 'НейроСобес',
            buttonUrl: 'https://example.invalid/welcome',
            unsubscribeBaseUrl: 'https://example.invalid/unsubscribe',
        );
        $routing = (new ReflectionClass($message))->getAttributes(AsMessage::class)[0]->newInstance();
        self::assertSame('notification.command.sendInvitation', $routing->serializedTypeName);
        self::assertSame('notification-commands-transport', $routing->transport);
        self::assertSame('promotion', $message->purpose);
        self::assertNull($message->source);
        self::assertNull($message->userId);
    }
}
