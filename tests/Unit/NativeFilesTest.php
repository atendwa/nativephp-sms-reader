<?php

declare(strict_types=1);

use Atendwa\SmsReader\Events\SmsReceived;

function nativeFile(string $path): string
{
    return (string) file_get_contents(dirname(__DIR__, 2) . '/' . $path);
}

it('has Kotlin and Swift code behind every function of the manifest', function (): void {
    preg_match_all('/"android": "com\.atendwa\.smsreader\.SmsReaderFunctions\.(\w+)"/', nativeFile('nativephp.json'), $functions);

    expect($functions[1])->toHaveCount(4);

    foreach ($functions[1] as $function) {
        expect(nativeFile('resources/android/src/SmsReaderFunctions.kt'))->toContain("class {$function}(")
            ->and(nativeFile('nativephp.json'))->toContain("\"ios\": \"SmsReaderFunctions.{$function}\"")
            ->and(nativeFile('resources/ios/Sources/SmsReaderFunctions.swift'))->toContain("class {$function}:");
    }
});

it('lets only the phone itself deliver messages', function (): void {
    expect(nativeFile('nativephp.json'))
        ->toContain('"exported": true')
        ->toContain('"permission": "android.permission.BROADCAST_SMS"');
});

it('sends the event under the name of the class, with its fields', function (): void {
    $receiver = nativeFile('resources/android/src/SmsReceiver.kt');

    expect($receiver)->toContain(str_replace('\\', '\\\\', SmsReceived::class))
        ->and(new SmsReceived(sender: 'MPESA', body: 'Confirmed.', timestamp: 1000, id: 'MPESA_1000'))
        ->toHaveProperties(['sender' => 'MPESA', 'body' => 'Confirmed.', 'timestamp' => 1000, 'id' => 'MPESA_1000']);
});
