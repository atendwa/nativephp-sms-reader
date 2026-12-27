---
title: From phone to PHP
summary: The two ways a message travels, one when PHP asks and one when Android tells.
kind: concept
needs: [what-it-is]
---

## PHP asks

Every method sends the name of a function and its options as JSON, and gets JSON back.

```codebook
show: src/SmsReader.php#SmsReader.ask
```

The errors never repeat what the phone answered. That answer may hold messages, and errors end up in logs.

`listSenders` leaves out every address without a letter. Those are private numbers, and an app that lets the user choose a company has no use for them.

## Android tells

Android sends a broadcast for each new message. `SmsReceiver` puts the parts of a long message together and passes it on as the event `SmsReceived`.

```codebook
show: src/Events/SmsReceived.php
```

The Kotlin code holds the full name of this class as text. A test checks that both still match.

This only works while the app runs. A closed app has no PHP to tell, so the app reads the inbox when it opens.
