# atendwa/nativephp-sms-reader

[![PHP](https://img.shields.io/packagist/dependency-v/atendwa/nativephp-sms-reader/php?label=php&color=777BB4)](https://packagist.org/packages/atendwa/nativephp-sms-reader)
[![Laravel](https://img.shields.io/packagist/dependency-v/atendwa/nativephp-sms-reader/illuminate%2Fsupport?label=laravel&color=FF2D20)](https://packagist.org/packages/atendwa/nativephp-sms-reader)
[![NativePHP Mobile](https://img.shields.io/packagist/dependency-v/atendwa/nativephp-sms-reader/nativephp%2Fmobile?label=nativephp&color=00AAA6)](https://nativephp.com/docs/mobile)
[![Release](https://img.shields.io/packagist/v/atendwa/nativephp-sms-reader?label=release&color=007EC6)](https://packagist.org/packages/atendwa/nativephp-sms-reader)
[![License](https://img.shields.io/packagist/l/atendwa/nativephp-sms-reader?label=license&color=97CA00)](https://github.com/atendwa/nativephp-sms-reader/blob/develop/LICENSE.md)
[![Tests](https://github.com/atendwa/nativephp-sms-reader/actions/workflows/tests.yml/badge.svg?branch=develop)](https://github.com/atendwa/nativephp-sms-reader/actions/workflows/tests.yml)
[![Quality](https://github.com/atendwa/nativephp-sms-reader/actions/workflows/quality.yml/badge.svg?branch=develop)](https://github.com/atendwa/nativephp-sms-reader/actions/workflows/quality.yml)

Reads SMS messages on Android in [NativePHP Mobile](https://nativephp.com/docs/mobile) apps, and tells your app when a new one arrives.

**Before you build on it:** Google Play allows `READ_SMS` and `RECEIVE_SMS` for few kinds of apps, and only after you fill in a declaration. Read
[their rules](https://support.google.com/googleplay/android-developer/answer/10208820) first. Apps that you hand out yourself are not affected.

## Requirements

- PHP 8.3 or newer
- Laravel 12.20 or newer, or 13
- NativePHP Mobile 3.3 or newer, or 4
- Android. On the web, in Artisan and on iOS, where no app may read SMS, every method returns an empty answer. Your code runs there too.

## Installation

```bash
composer require atendwa/nativephp-sms-reader
php artisan native:plugin:register atendwa/nativephp-sms-reader
php artisan native:run android
```

The second command adds the plugin to `app/Providers/NativeServiceProvider.php`. Native code only changes when the app is built again.

## Ask for permission

```php
use Atendwa\SmsReader\Facades\SmsReader;

if (! SmsReader::hasPermission()) {
    SmsReader::requestPermission();
}
```

`requestPermission()` shows Android's question and returns at once, so ask `hasPermission()` again when the user is back. After two refusals Android
stops showing the question, and only the phone's settings can change it.

## Read messages

```php
$messages = SmsReader::getMessages([
    'sender' => 'MPESA',
    'limit' => 500,
    'since' => now()->subDays(30)->getTimestampMs(),
]);
```

Each message has `id`, `sender`, `body` and `timestamp`, the newest first. All options may be left out.

| Option   | Meaning                                                  |
|----------|----------------------------------------------------------|
| `sender` | Only this sender, written exactly as on the phone        |
| `limit`  | How many at most, 500 by default                         |
| `since`  | Only messages after this time, in **milliseconds**       |

Several senders at once, merged and with the newest first:

```php
SmsReader::getMessagesForSenders(['MPESA', 'airtelmoney'], sinceMs: $since, limitEach: 500);
```

To let the user choose, list who wrote. Only senders with a name are in it, so private numbers never leave the inbox:

```php
SmsReader::listSenders(); // [['address' => 'MPESA', 'count' => 212, 'latest' => 1766800000000], ...]
```

## Listen for new messages

```php
use Atendwa\SmsReader\Events\SmsReceived;
use Native\Mobile\Attributes\OnNative;

#[OnNative(SmsReceived::class)]
public function onSmsReceived(string $sender, string $body, int $timestamp, string $id): void
{
    //
}
```

This works while the app runs. For what came in between, read the inbox with `since` when the app opens.

Any app can write any name in an SMS, so do not treat a message as proof that something was paid.

## JavaScript

```js
import {
    getMessages, getMessagesForSenders, hasPermission, listSenders, offSmsReceived, onSmsReceived, requestPermission,
} from './vendor/atendwa/nativephp-sms-reader/resources/js/smsReader.js';
```

The functions do the same as those in PHP and return promises. TypeScript definitions are in `smsReader.d.ts`.

### Vue 3 (Composition API)

```vue
<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { getMessages, onSmsReceived, offSmsReceived } from
    './vendor/atendwa/nativephp-sms-reader/resources/js/smsReader.js';

const messages = ref([]);
const error = ref(null);

async function loadMessages() {
    try {
        messages.value = await getMessages({ sender: 'MPESA', limit: 50 });
    } catch (e) {
        error.value = e.message;
    }
}

const handleIncoming = (sms) => {
    messages.value.unshift(sms);
};

onMounted(() => {
    loadMessages();
    onSmsReceived(handleIncoming);
});

onUnmounted(() => {
    offSmsReceived(handleIncoming);
});
</script>
```

## When something fails

On the phone, failures throw a `RuntimeException`. In JavaScript it is an `Error`.

| Message has                    | What to do                                                       |
|--------------------------------|------------------------------------------------------------------|
| `not found in bridge registry` | Register the plugin and build the app again                      |
| `[PERMISSION_REQUIRED]`        | Android just asked the user. Try again once they agreed          |
| `[PERMISSION_DENIED]`          | Call `requestPermission()`                                       |

`SmsReader::getRawResponse()` returns the answer of the phone as it is. It holds full messages, so keep it out of your logs.

## Contributing

`composer quality` runs all checks, `composer test` the tests. The project's book is in `.codebook`.

## License

MIT. See [LICENSE.md](https://github.com/atendwa/nativephp-sms-reader/blob/develop/LICENSE.md).
