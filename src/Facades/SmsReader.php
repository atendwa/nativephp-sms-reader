<?php

declare(strict_types=1);

namespace Atendwa\SmsReader\Facades;

use Illuminate\Support\Facades\Facade;
use Override;

/**
 * @method static list<array{id: string, sender: string, body: string, timestamp: int}> getMessages(array{sender?: string, limit?: int, since?: int} $options = [])
 * @method static list<array{id: string, sender: string, body: string, timestamp: int}> getMessagesForSenders(array<array-key, string> $senders, ?int $sinceMs = null, int $limitEach = 500)
 * @method static list<array{address: string, count: int, latest: int}> listSenders()
 * @method static bool isAvailable()
 * @method static bool hasPermission()
 * @method static void requestPermission()
 * @method static ?string getRawResponse(array<string, mixed> $options = [])
 *
 * @see \Atendwa\SmsReader\SmsReader
 */
class SmsReader extends Facade
{
    #[Override]
    protected static function getFacadeAccessor(): string
    {
        return 'sms-reader';
    }
}
