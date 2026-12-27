<?php

declare(strict_types=1);

namespace Atendwa\SmsReader;

use ReflectionFunction;
use RuntimeException;

/**
 * @phpstan-type Message array{id: string, sender: string, body: string, timestamp: int}
 * @phpstan-type Sender array{address: string, count: int, latest: int}
 */
class SmsReader
{
    /**
     * @param  array{sender?: string, limit?: int, since?: int}  $options
     *
     * @return list<Message>
     *
     * @throws RuntimeException
     */
    public function getMessages(array $options = []): array
    {
        /** @var list<Message> */
        return $this->rows('SmsReader.GetMessages', 'messages', $options);
    }

    /**
     * @param  array<array-key, string>  $senders
     *
     * @return list<Message>
     *
     * @throws RuntimeException
     */
    public function getMessagesForSenders(array $senders, ?int $sinceMs = null, int $limitEach = 500): array
    {
        $messages = [];

        foreach ($senders as $sender) {
            $options = ['sender' => $sender, 'limit' => $limitEach];

            array_push($messages, ...$this->getMessages($sinceMs === null ? $options : [...$options, 'since' => $sinceMs]));
        }

        usort($messages, fn (array $a, array $b): int => $b['timestamp'] <=> $a['timestamp']);

        return $messages;
    }

    /**
     * @return list<Sender>
     *
     * @throws RuntimeException
     */
    public function listSenders(): array
    {
        /** @var list<Sender> */
        return $this->rows('SmsReader.ListSenders', 'senders');
    }

    public function isAvailable(): bool
    {
        return $this->isOnDevice();
    }

    /**
     * @throws RuntimeException
     */
    public function hasPermission(): bool
    {
        return $this->isOnDevice() && ($this->ask('SmsReader.HasPermission')['granted'] ?? false) === true;
    }

    /**
     * @throws RuntimeException
     */
    public function requestPermission(): void
    {
        if ($this->isOnDevice()) {
            $this->ask('SmsReader.RequestPermission');
        }
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function getRawResponse(array $options = []): ?string
    {
        if (! $this->isOnDevice()) {
            return 'nativephp_call() does not exist — not running inside NativePHP Android runtime.';
        }

        $response = $this->callBridge('SmsReader.GetMessages', (string) json_encode($options));

        return is_string($response) ? $response : null;
    }

    protected function isOnDevice(): bool
    {
        return function_exists('nativephp_call') && (new ReflectionFunction('nativephp_call'))->isInternal();
    }

    protected function callBridge(string $method, string $payload): mixed
    {
        return nativephp_call($method, $payload);
    }

    /**
     * @param  array<string, mixed>  $options
     *
     * @return list<mixed>
     *
     * @throws RuntimeException
     */
    private function rows(string $method, string $key, array $options = []): array
    {
        if (! $this->isOnDevice()) {
            return [];
        }

        $rows = $this->ask($method, $options)[$key] ?? null;

        throw_if(! is_array($rows), RuntimeException::class, "{$method} returned an unexpected structure, without a list of {$key}.");

        return array_values($rows);
    }

    /**
     * @param  array<string, mixed>  $options
     *
     * @return array<array-key, mixed>
     *
     * @throws RuntimeException
     */
    private function ask(string $method, array $options = []): array
    {
        $response = $this->callBridge($method, (string) json_encode((object) $options));

        throw_if(
            ! is_string($response) || $response === '',
            RuntimeException::class,
            "{$method} not found in bridge registry. Was the plugin registered and the app rebuilt?",
        );

        $answer = json_decode($response, associative: true);

        throw_if(! is_array($answer), RuntimeException::class, "{$method} returned invalid JSON.");

        throw_if(($answer['status'] ?? null) === 'error', RuntimeException::class, $this->describe($answer));

        return $answer;
    }

    /**
     * @param  array<array-key, mixed>  $error
     */
    private function describe(array $error): string
    {
        $message = is_string($error['message'] ?? null) ? $error['message'] : 'Unknown bridge error';
        $code = is_string($error['code'] ?? null) ? $error['code'] : 'UNKNOWN_ERROR';

        return "SmsReader bridge error [{$code}]: {$message}";
    }
}
