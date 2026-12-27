---
title: Traps
summary: Mistakes that were made here before.
kind: reference
needs: [from-phone-to-php]
---

## The receiver must be exported

Version 1.0 had `exported: false`, to keep other apps out. But the part of Android that sends the broadcast is itself another app, so it was kept out
too. The receiver is now exported, and asks the sender for `BROADCAST_SMS`. Only Android has that permission.

## Nothing of a message goes into a log

Version 1.0 wrote every answer of the phone to the Laravel log, with the text of all messages. Codes for signing in and account balances were in it.
Log how many messages came, never what they say or who sent them.

## Numbers change their type

A number in PHP may arrive in Kotlin as `Int`, `Long` or `Double`. Reading it as one of them ignores the other two without an error. Read it as
`Number`, and convert it.

## The limit is counted while reading

`LIMIT` inside the sort order works on some phones only, because Android does not promise it. The loop stops at the limit instead.

## The tests do not run Kotlin

They fake the phone in `tests/FakePhone.php`, and compare names in the Kotlin files. After a change in Kotlin, build an app with the plugin and try it
on a phone or an emulator: `adb emu sms send MPESA "Test"` sends a message to an emulator.
