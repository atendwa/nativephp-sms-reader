---
title: What it is
summary: What the plugin does, and what it leaves to the app.
kind: concept
---

The plugin reads the SMS inbox of an Android phone for a Laravel app that runs on the phone itself, with NativePHP Mobile. It also tells the app when
a message arrives.

It has two halves. The Kotlin code in `resources/android/src` talks to Android. The PHP class `SmsReader` calls it and checks the answers.
`nativephp.json` connects them, and is where NativePHP reads which permissions the app needs.

The plugin does not understand messages. What an M-Pesa message says, and what to store of it, is up to the app.

## Away from the phone

```codebook
show: src/SmsReader.php#SmsReader.isOnDevice
```

On a computer, NativePHP defines a PHP function with the same name, which talks to its preview app. The real one comes from the PHP on the phone, so
only an internal function counts. Everywhere else, every method returns an empty answer.
