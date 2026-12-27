# Changelog

All notable changes to `atendwa/nativephp-sms-reader` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.1.0] - 2026-12-27

### Added

- `hasPermission()` and `requestPermission()`, so you can explain why before Android asks.
- `listSenders()` lists the senders with a name, to let the user choose.
- `isAvailable()` tells whether the app runs on a phone.
- Works with NativePHP Mobile 4 and Laravel 13.

### Changed

- Needs PHP 8.3, Laravel 12.20 and NativePHP Mobile 3.3 or newer.

### Fixed

- `SmsReceived` was never sent, tested on Android 15: Android was not allowed to deliver to the plugin. Now only Android can.
- `limit` and `since` were ignored when they arrived as another number type.
- On iOS, reading messages failed instead of returning none.
- Error messages ended in a stray `}`.

### Security

- Every incoming message was written in full to the Laravel log, codes and balances included. Clear old logs of your app: they may still hold them.
- Errors no longer repeat what the phone answered, and the Android log no longer names senders.

## [1.0.0] - 2026-02-23

### Added
- `SmsReader::getMessages()` — query the device inbox with optional `sender`, `limit`, and `since` filters.
- `SmsReader::getMessagesForSenders()` — batch inbox queries across multiple senders; results merged and sorted by timestamp descending.
- `SmsReader::getRawResponse()` — return the raw JSON string from the native bridge (useful for debugging).
- `SmsReceived` event — dispatched in real time via `NativeActionCoordinator` whenever a new SMS arrives.
- Android `BroadcastReceiver` (`SmsReceiver`) with multi-part (multi-PDU) SMS reconstruction.
- Android `BridgeFunction` (`SmsReaderFunctions.GetMessages`) with runtime permission handling (`READ_SMS`).
- `nativephp.json` manifest declaring permissions, receiver, and bridge function registration.
- JavaScript bridge (`resources/js/smsReader.js`) — `getMessages`, `getMessagesForSenders`, `onSmsReceived`, `offSmsReceived`, `SMS_RECEIVED_EVENT`.
- TypeScript definitions (`resources/js/smsReader.d.ts`).
- Pest test suite covering happy paths, error paths, and the `SmsReceived` event.

[Unreleased]: https://github.com/atendwa/nativephp-sms-reader/compare/v1.1.0...HEAD
[1.1.0]: https://github.com/atendwa/nativephp-sms-reader/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/atendwa/nativephp-sms-reader/releases/tag/v1.0.0
