# Every screen, field by field

The plugin adds one settings page and one log page under **Settings → Whats360**,
and one console command.

## Settings → Whats360 Order Alerts

### Tab: Connection

| Field | What it does |
| --- | --- |
| API token | The account token from the Whats360 dashboard. Stored in the settings record, never written to the log, never exported. |
| Device | The `instance_id` the API expects. This is the instance name the API lists (`GET /instances`), for example `whats360user` — not the phone number and not the name shown on the device card. |
| Service address | Base URL of the API. Default `https://whats360.live/api/v1`. Must be `https`. |
| Country code | Added in front of a number that starts with `0`. Empty sends the number as the store saved it. |
| Allow a local service address | Testing only. Turns off the `https` and public-host checks so the plugin can reach a receiver on the same machine. |
| Timeout | Seconds one request may take. Default 20. |

### Tab: Delivery

| Field | What it does |
| --- | --- |
| Send immediately | On: try to send as soon as the event happens. Off: the row waits for the scheduler. |
| Attempts per message | How many times a message may be tried before it is marked failed. Default 3. |
| Minutes between attempts | The base wait. It grows with each attempt: 5 means the second try is 10 minutes after the first. |

### Tab: Events

One switch per event. Only **Order created** is on after install. A switched-off
event writes no row and sends nothing.

### Tab: Messages

One template per event, with the placeholders `{order_number}`, `{order_total}`,
`{order_currency}`, `{customer_name}`, `{site_name}`, `{order_status}`,
`{order_url}`. An empty box uses the built-in default for that event. An unknown
placeholder is left as written, so a typo shows up in the message instead of
vanishing.

### Tab: Order status map

One line per store status, as `code=event_key`:

```
in_progress=order_confirmed
complete=order_delivered
canceled=order_cancelled
```

Blank lines and lines starting with `#` are ignored, and a line naming an event
the plugin does not know is dropped rather than guessed at. A status with no
line sends nothing.

## Settings → Whats360 Message Log

Read only: there is no form and nothing to delete by hand. Columns: id, queued
at, event, order, recipient, status (queued / sent / failed / skipped), attempts,
HTTP code, message text, and the reason a message did not go.

## Console

```
php artisan whats360:alerts:send --limit=25
```

Sends the messages that are due. The plugin registers it on the scheduler every
minute, so the ordinary October cron entry is enough.
