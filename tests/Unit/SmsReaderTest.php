<?php

declare(strict_types=1);

use Atendwa\SmsReader\Facades\SmsReader as Facade;
use Atendwa\SmsReader\SmsReader;
use Atendwa\SmsReader\Tests\FakePhone;

it('returns nothing and does not fail away from a phone', function (): void {
    $reader = new SmsReader;
    $reader->requestPermission();

    expect($reader->isAvailable())->toBeFalse()
        ->and($reader->hasPermission())->toBeFalse()
        ->and($reader->getMessages(['sender' => 'MPESA']))->toBe([])
        ->and($reader->getMessagesForSenders(['MPESA']))->toBe([])
        ->and($reader->listSenders())->toBe([])
        ->and($reader->getRawResponse())->toContain('nativephp_call() does not exist');
});

it('answers through the facade', function (): void {
    expect(Facade::getFacadeRoot())->toBeInstanceOf(SmsReader::class)->and(Facade::getMessages())->toBe([]);
});

it('returns the messages of the phone and sends the options along', function (): void {
    $message = ['id' => '7', 'sender' => 'MPESA', 'body' => 'Confirmed.', 'timestamp' => 1000];
    $phone = FakePhone::answering(json_encode(['messages' => [$message]]));

    expect($phone->getMessages(['sender' => 'MPESA', 'limit' => 5]))->toBe([$message])
        ->and($phone->calls)->toBe([['method' => 'SmsReader.GetMessages', 'options' => ['sender' => 'MPESA', 'limit' => 5]]]);
});

it('merges the messages of several senders, the newest first', function (): void {
    $times = ['MPESA' => 1000, 'airtelmoney' => 3000, 'EQUITY' => 2000];

    $phone = new FakePhone(function (array $options) use ($times): string {
        $sender = is_string($options['sender'] ?? null) ? $options['sender'] : '';

        return (string) json_encode(['messages' => [['id' => $sender, 'sender' => $sender, 'body' => '', 'timestamp' => $times[$sender] ?? 0]]]);
    });

    expect(array_column($phone->getMessagesForSenders(array_keys($times)), 'sender'))->toBe(['airtelmoney', 'EQUITY', 'MPESA']);
});

it('asks each sender with the limit, and with the time only when there is one', function (): void {
    $phone = FakePhone::answering('{"messages":[]}');

    $phone->getMessagesForSenders(['MPESA'], sinceMs: 1_000_000, limitEach: 5);
    $phone->getMessagesForSenders(['EQUITY']);

    expect(array_column($phone->calls, 'options'))->toBe([
        ['sender' => 'MPESA', 'limit' => 5, 'since' => 1_000_000],
        ['sender' => 'EQUITY', 'limit' => 500],
    ]);
});

it('lists the senders', function (): void {
    $sender = ['address' => 'MPESA', 'count' => 12, 'latest' => 5000];
    $phone = FakePhone::answering(json_encode(['senders' => [$sender]]));

    expect($phone->listSenders())->toBe([$sender])->and(array_column($phone->calls, 'method'))->toBe(['SmsReader.ListSenders']);
});

it('knows whether it may read', function (string $answer, bool $isAllowed): void {
    expect(FakePhone::answering($answer)->hasPermission())->toBe($isAllowed);
})->with([
    'granted' => ['{"granted":true}', true],
    'refused' => ['{"granted":false}', false],
    'no answer in it' => ['{}', false],
]);

it('asks for permission', function (): void {
    $phone = FakePhone::answering('{"requested":true}');
    $phone->requestPermission();

    expect(array_column($phone->calls, 'method'))->toBe(['SmsReader.RequestPermission']);
});

it('says what went wrong', function (mixed $response, string $message): void {
    expect(fn (): array => FakePhone::answering($response)->getMessages())->toThrow(RuntimeException::class, $message);
})->with([
    'the plugin is not built in' => [null, 'SmsReader.GetMessages not found in bridge registry'],
    'an empty answer' => ['', 'not found in bridge registry'],
    'no JSON' => ['not-json', 'invalid JSON'],
    'no messages' => ['{"data":[]}', 'unexpected structure'],
    'messages that are no list' => ['{"messages":"none"}', 'unexpected structure'],
    'an error without details' => ['{"status":"error"}', '[UNKNOWN_ERROR]: Unknown bridge error'],
]);

it('gives the error of the phone word for word', function (): void {
    $phone = FakePhone::answering('{"status":"error","code":"PERMISSION_DENIED","message":"Refused"}');

    expect(fn (): array => $phone->getMessages())->toThrow(new RuntimeException('SmsReader bridge error [PERMISSION_DENIED]: Refused'));
});

it('keeps what the phone sent out of the error', function (): void {
    expect(fn (): array => FakePhone::answering('Your code is 4821')->getMessages())
        ->toThrow(fn (RuntimeException $error) => expect($error->getMessage())->not->toContain('4821'));
});

it('returns the raw answer untouched', function (mixed $response, ?string $raw): void {
    expect(FakePhone::answering($response)->getRawResponse())->toBe($raw);
})->with([
    'text' => ['not-json', 'not-json'],
    'nothing' => [null, null],
]);
