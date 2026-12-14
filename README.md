# Whats360 Order Alerts for October CMS

Sends a WhatsApp message to the store owner when an order is created or its
status changes, using the Whats360 API. Free and open source, GPL-3.0-or-later.

The repository holds two plugins:

| Plugin | What it does |
| --- | --- |
| `whats360/orderalerts` (`Whats360.OrderAlerts`) | Settings, message templates, the send queue with retries, and the read-only message log. |
| `whats360/shopaholic` (`Whats360.Shopaholic`) | Adapter for Shopaholic. Reads the order, works out which of the six events happened, and hands it to the base plugin. |

A store on another e-commerce plugin needs one small adapter of its own; the
base plugin does not change.

## Documentation

- [Live walkthrough (English)](docs/en/live-walkthrough.md) — every setting, every
  placeholder, the message log and a troubleshooting table, with screenshots taken from a
  running October install.
- [دليل مصوّر بالعربية](docs/ar/live-walkthrough.md) — نفس الشرح بالعربي مع الصور.

## Requirements

- October CMS 4.x (tested on v4.4.15) and PHP 8.2 or newer.
- A Whats360 account with a connected device, its API token and the device id.
- For the adapter: Shopaholic (`Lovata.Shopaholic`) and Orders for Shopaholic
  (`Lovata.OrdersShopaholic`).

## Installation

Copy the two plugin folders into the project:

```
plugins/whats360/orderalerts
plugins/whats360/shopaholic
```

then run:

```
php artisan october:migrate
```

The plugins appear under **Settings → Whats360**. Only `order_created` is
switched on after install.

## Settings

**Connection** — API token, device, service address (default
`https://whats360.live/api/v1`), country code, timeout.

The device is the `instance_id` the API expects, which is the instance name the
API lists for the account (`GET /instances`), for example `whats360user`. It is
not the phone number and not the name on the device card; a phone number there
comes back as `instance not found`.

**Delivery** — send immediately or wait for the scheduler, attempts per message,
minutes between attempts.

**Events** — one switch per event.

**Messages** — one template per event. Placeholders: `{order_number}`,
`{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`,
`{order_status}`, `{order_url}`. An empty box uses the built-in default.

**Order status map** — one line per store status, as `code=event_key`:

```
in_progress=order_confirmed
complete=order_delivered
canceled=order_cancelled
```

A status with no line sends nothing. The adapter matches on the Shopaholic
status `code` (falling back to its name).

## The six events

| Event key | Switch | Fires when |
| --- | --- | --- |
| `order_created` | `enable_created` (on by default) | The order is saved for the first time |
| `order_confirmed` | `enable_confirmed` | The mapped status is set |
| `order_shipped` | `enable_shipped` | The mapped status is set |
| `order_delivered` | `enable_delivered` | The mapped status is set |
| `order_cancelled` | `enable_cancelled` | The mapped status is set |
| `order_refunded` | `enable_refunded` | The mapped status is set |

## Sending

Every alert is a row in `whats360_order_alerts_messages`, with its status,
attempts, the HTTP code and the answer the service gave. A message is tried as
soon as the event happens, and the scheduler retries the ones that failed:

```
php artisan whats360:alerts:send
```

The plugin registers that command on the scheduler every minute, so the usual
October cron entry is enough. A refusal leaves the next attempt free; a send the
service accepted is never repeated, and two events on one order that would send
exactly the same words send once.

The message log is read only, under **Settings → Whats360 → Whats360 Message
Log**.

## Guards

The send path refuses an address that is not `https`, an address that resolves
to a loopback, private or reserved host, and it never follows a redirect. The
API token is stripped from anything the plugin stores or shows. The "allow a
local service address" switch exists for testing only and turns those address
checks off.

## What leaves the site

The recipient, the message text and the device id, with the account token, go
to the service address. Nothing else leaves the site.

## Tested

October CMS v4.4.15, PHP 8.3, Shopaholic 1.33.0, Orders for Shopaholic 1.33.2.
An order was created and its status changed, and both alerts reached the send
path. A real order was then sent through the live Whats360 API and the service
answered HTTP 200 with `Message sent successfully!`. See `docs/TESTING.md` for
the exact run.

## More documentation

- `manifest.json` — the plugin's identity, requirements, events and the service
  contract, in one file.
- `docs/en/screens.md` and `docs/ar/screens.md` — every screen and every field.
- `docs/en/install-shared-hosting.md` and `docs/ar/install-shared-hosting.md` —
  installing on a shared PHP host.
- `docs/TESTING.md` — what was run, and what it answered.

## Licence

GPL-3.0-or-later. See `LICENSE.md`.

## Standalone repositories and full guides

- [Whats360 Order Alerts base plugin](https://github.com/whats360-api/whats360-octobercms-orderalerts) · [Arabic illustrated guide](docs/1-whats360-order-alerts-ar.pdf)
- [Shopaholic adapter](https://github.com/whats360-api/whats360-octobercms-shopaholic) · [Arabic illustrated guide](docs/whats360-shopaholic-ar.pdf)
- [OFFLINE Mall adapter](https://github.com/whats360-api/whats360-octobercms-mall) · [Arabic illustrated guide](docs/whats360-mall-ar.pdf)
- [Source-only distribution ZIPs and entity JSON](dist/)
