<?php

declare(strict_types=1);

namespace Atendwa\SmsReader\Tests;

use Atendwa\SmsReader\SmsReader;
use Closure;
use Override;

class FakePhone extends SmsReader
{
    /** @var list<array{method: string, options: mixed}> */
    public array $calls = [];

    /**
     * @param  Closure(array<array-key, mixed>): mixed  $answer
     */
    public function __construct(private readonly Closure $answer) {}

    public static function answering(mixed $response): self
    {
        return new self(fn (): mixed => $response);
    }

    #[Override]
    protected function isOnDevice(): bool
    {
        return true;
    }

    #[Override]
    protected function callBridge(string $method, string $payload): mixed
    {
        $options = json_decode($payload, associative: true);
        $this->calls[] = ['method' => $method, 'options' => $options];

        return ($this->answer)(is_array($options) ? $options : []);
    }
}
