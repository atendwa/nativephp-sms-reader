<?php

declare(strict_types=1);

namespace Atendwa\SmsReader\Events;

readonly class SmsReceived
{
    public function __construct(
        public string $sender,
        public string $body,
        public int $timestamp,
        public string $id,
    ) {}
}
