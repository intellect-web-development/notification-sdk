# notification-sdk

HTTP-клиент и контракты команд универсального сервиса Notification (доставка писем и Telegram). Пакет `intellect-web-development/notification-sdk`, namespace `IWD\NotificationSdk\`.

Чеклист подключения продукта: корневой `../notification/INTEGRATION.md`.

Сервис не знает оферты и торговые сигналы. Продукт решает, кому писать, собирает текст и либо читает подписку по HTTP, либо кладёт команду в `notification.commands`.

```php
$recipient = $client->recipient(7);
$client->changeSubscriptions(7, ['email' => false]);
$client->unsubscribe($token);
```

Токен — персональный JWT (аудитория `notification`, scopes `notification:recipients:read` и `notification:recipients:write`).

Команды: `notification.command.ensureRecipient`, `notification.command.send`. Классы — `IWD\NotificationSdk\Message\Command\*`. Транспорт продукта — `examples/symfony/messenger.yaml` (`queues: false`).

## Приглашения

`IWD\NotificationSdk\Message\Command\SendInvitationMessage` публикует `notification.command.sendInvitation`. Для каждой попытки используйте стабильный `reference` внутри Customer. Согласие относится к адресу и цели `purpose`. Передайте источник и дату ISO 8601 с часовым поясом либо два null для проверки существующего согласия. После регистрации передайте числовой `userId`. Только для подтверждённого владельцем email можно передать `emailVerified=true`. Токен из обязательной ссылки отписки передайте в `NotificationClient::unsubscribe()`. Повторная команда не снимает отзыв. Подробности в разделе «Приглашения до и после регистрации» файла `../notification/INTEGRATION.md`.

### Согласие на приглашения

```php
$client->registerEmailConsent($email, 'promotion', 'signup-form', $confirmedAt);
$consent = $client->getEmailConsent($email, 'promotion');
$client->revokeEmailConsent($email, 'promotion', 'support');
```

Дата передаётся строкой ISO 8601 с часовым поясом. Методы возвращают `EmailConsent` с текущим состоянием и историей, при отсутствии записи чтение вернёт null. Повторная регистрация сохраняет отписку. Чтение требует `notification:recipients:read`, изменение требует `notification:recipients:write`.
