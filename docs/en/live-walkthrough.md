# Whats360 Order Alerts for October CMS — live walkthrough

This walkthrough was written against a running October CMS 4.4.15 install with Shopaholic
(Lovata.Shopaholic 1.33, Lovata.OrdersShopaholic 1.33) and the Whats360 plugins below.
Every screenshot in this page comes from that live install, not from a mockup. The copy the
screenshots come from runs at `https://w360oct.alwaysdata.net/october` (plugin 1.0.1).

Screenshots live in `docs/images/` and are referenced by file name, so the same page works
on GitHub and in the printed PDF.

- `2-backend.png` — the October backend after signing in.
- `3-settings.png` — the Whats360 Order Alerts settings screen.
- `4-messages.png` — the Whats360 Message Log with a real order in it.
- `5-orders.png` — the Shopaholic order list showing the same order.

## What the plugin does

When a customer places an order, or when you move that order to another status, the plugin
builds a short WhatsApp message from the order and hands it to your Whats360 account.
Nothing is sent until you switch the event on and save a token.

The plugin never sends to a customer you did not configure: the phone number always comes
from the order itself (the `phone` property of the order, or the phone on the order's user).

## Requirements

| Item | What you need |
| --- | --- |
| October CMS | 3.5 or newer (tested on 4.4.15) |
| PHP | 8.1 or newer, with the `curl` extension |
| Store plugin | `Lovata.Shopaholic` and `Lovata.OrdersShopaholic` (the Shopaholic adapter) |
| Whats360 | An account, an API token, and the device id that should send the message |

The base plugin `Whats360.OrderAlerts` works on its own: any code can call
`Dispatcher::dispatch('order_created', $data)` with the same array the Shopaholic adapter
builds. The Shopaholic adapter `Whats360.Shopaholic` is the part that listens to Shopaholic.

## Install

### From the October marketplace

1. Open **Settings → System → Updates & Plugins** in the backend.
2. Search for **Whats360 Order Alerts** and install it.
3. If you use Shopaholic, install **Whats360 Order Alerts for Shopaholic** too.

### From a package

1. Copy `plugins/whats360/orderalerts` and `plugins/whats360/shopaholic` into your site's
   `plugins/whats360/` folder.
2. Sign in to the backend and open **Settings → System → Updates & Plugins → Check for updates**,
   or run `php artisan october:migrate`.

The plugin creates one table, `whats360_order_alerts_messages`, which holds the message log.

## The settings screen

Open **Settings → Misc → Whats360 Order Alerts**. The screen is one form with four blocks:
Connection, Delivery, Events, and Messages + the status map.

![Whats360 Order Alerts settings](../images/3-settings.png)

### Connection

| Field | What it does | What happens when you change it |
| --- | --- | --- |
| **API token** | The account token from your Whats360 dashboard. | Saved encrypted-at-rest by October's settings model and never written to the log. The box looks empty after you save: October never re-displays a password field. Leave it untouched to keep the token, type a new one to replace it. |
| **Device** | The device id that sends the message, exactly as it appears in the Whats360 dashboard. | This is the instance id (for example `whats360user`), not your phone number. A phone number here makes the service answer `instance not found`. |
| **Service address** | The Whats360 API base address. | Default `https://whats360.live/api/v1`. Change it only if your account is on another host. |
| **Country code** | Digits added in front of a local phone number that starts with `0`. | Leave empty to send the number exactly as the store saved it. Set it (for example `20`) when your customers type `0100…` instead of `+20100…`. |
| **Allow a local service address** | Testing switch. | Off in production. On lets the send path reach `http://` and private hosts, which it otherwise refuses. |
| **Timeout (seconds)** | How long one HTTP call to Whats360 may take. | Default 20. Raise it if your host is slow, lower it if a stuck call delays the order page. |

### Delivery

| Field | What it does | What happens when you change it |
| --- | --- | --- |
| **Send immediately** | Try to send as soon as the order event happens. | On: the customer's message leaves during the same request that saved the order. Off: the row waits in the queue for the scheduler (`whats360:alerts:send`, which the plugin schedules every minute). Turn it off on hosts where a slow API call would slow the checkout. |
| **Attempts per message** | How many times the queue tries one message. | Default 3. After the last attempt the row stays in the log with status `failed` and the reason. |
| **Minutes between attempts** | The base wait before a retry. | Default 5. The wait grows with each attempt: 5 means the second try is 10 minutes after the first, the third 15. |

### Events

Six switches, one per event, using the same keys as the Whats360 plugins for Joomla,
VirtueMart and the rest:

| Switch | Event key | When it fires |
| --- | --- | --- |
| Order created | `order_created` | A new order is saved. On by default. |
| Order confirmed | `order_confirmed` | The order moves to a status your status map points at this key. |
| Order shipped | `order_shipped` | Same, for the shipped status. |
| Order delivered | `order_delivered` | Same, for the delivered status. |
| Order cancelled | `order_cancelled` | Same, for the cancelled status. |
| Order refunded | `order_refunded` | Same, for the refunded status. |

A switch that is off means the event never reaches the queue, whatever the order does.

### Messages

One box per event. An empty box uses the built-in default, so you only fill in the events
you want to word differently.

Placeholders you can use in any box:

| Placeholder | Value |
| --- | --- |
| `{order_number}` | The order number as the store shows it. |
| `{order_total}` | The order total, two decimals, no currency symbol. |
| `{order_currency}` | The currency code saved on the order. |
| `{customer_name}` | First and last name from the order, or the name on the order's user. |
| `{site_name}` | The multisite name when you use one, otherwise the application name. |
| `{order_status}` | The status code of the order at the moment of the event. |
| `{order_url}` | A link to the order, when the adapter can build one. Empty otherwise. |

The defaults, for reference:

| Event | Default text |
| --- | --- |
| Order created | `New order {order_number} on {site_name}: {order_total} {order_currency}. Customer: {customer_name}.` |
| Order confirmed | `Order {order_number} is confirmed. Total {order_total} {order_currency}.` |
| Order shipped | `Order {order_number} has shipped. Customer: {customer_name}.` |
| Order delivered | `Order {order_number} was delivered. Total {order_total} {order_currency}.` |
| Order cancelled | `Order {order_number} was cancelled. Customer: {customer_name}.` |
| Order refunded | `Order {order_number} was refunded: {order_total} {order_currency}.` |

### Order status map

One line per store status, written as `code=event_key`:

```
new=order_created
processing=order_confirmed
shipped=order_shipped
delivered=order_delivered
cancelled=order_cancelled
refunded=order_refunded
```

- The left side is the status **code** in Shopaholic (Settings → Catalog → Order statuses),
  not the translated name. If a status has no code, the plugin falls back to its name.
- Blank lines and lines starting with `#` are ignored.
- A line naming an event the plugin does not know is dropped, not guessed at.
- A status with no line sends nothing. That is how you keep an internal status quiet.

## The order that produced the log entry

![Shopaholic orders](../images/5-orders.png)

`WA-261214-174050` is a real Shopaholic order on the test copy: status **New**, the
customer's phone (masked in the screenshot), and total `1499`. The phone is what the message goes to, taken from the order's `phone` property.

## The message log

![Whats360 message log](../images/4-messages.png)

Every alert the plugin queues is one row here, whether it was sent or not. The columns:

| Column | Meaning |
| --- | --- |
| **ID** | Row id. |
| **Queued at** | When the event created the row. |
| **Event** | Which of the six events produced it. |
| **Order** | The order number. |
| **Recipient** | The phone number the message is addressed to, digits only. |
| **Status** | `queued`, `sent` or `failed`. |
| **Attempts** | How many times the queue has tried this row. |
| **HTTP** | The HTTP status Whats360 answered with, once a call was made. |
| **Message** | The exact text that was sent (or will be sent). |
| **Reason** | The error, when a call failed. |

The row in the screenshot is `sent`: one attempt, and HTTP `200` from Whats360. The order is
real on October CMS 4.4.15 and the message went out to the customer's phone.

If the host blocks the outbound connection to `whats360.live:443`, the row stays `queued`
with **cURL error 7** in Reason. That is a host limit, not a plugin fault; the fix is a host
that allows outbound HTTPS.

## Troubleshooting

| What you see | Why | What to do |
| --- | --- | --- |
| The API token box is empty after saving | October never re-displays password fields. | Nothing to fix. Leave the box alone to keep the stored token, or type a new one to replace it. |
| `instance not found` in Reason | The Device field holds a phone number instead of the instance id. | Put the instance id from the Whats360 dashboard in **Device** (for example `whats360user`). |
| `cURL error 7: Failed to connect` | The server cannot open an outbound connection to `whats360.live:443`. | Ask the host to allow outbound HTTPS, or move the store to a host that does. This is the one failure the plugin cannot work around. |
| Row stays `queued` with no HTTP code | **Send immediately** is off and the scheduler has not run yet. | Wait for the next minute, or run `php artisan whats360:alerts:send`. |
| Row is `failed` after three attempts | The service kept answering with an error. | Read **Reason**, fix the token or the device, then create a new order or re-queue the row. |
| A status change sends nothing | The status has no line in the map, or its switch is off. | Add `code=event_key` for that status and switch the event on. |
| No message for a new order | **Order created** is off, or the order has no phone. | Switch it on, and make sure the order carries a `phone` property. |

## FAQ

**Does the plugin use WhatsApp templates?**
No. Messages are free text, built from the template boxes and the placeholders above. Meta
message templates and the Phone Number ID are not used.

**Does it send to my customer or to me?**
To the phone on the order. If you want a copy for yourself, add your own number as a
second order property and word a template around it.

**Can I use it without Shopaholic?**
Yes. The base plugin is independent: call
`\Whats360\OrderAlerts\Classes\Dispatcher::dispatch('order_created', $data)` with
`order_number`, `order_total`, `order_currency`, `customer_name`, `phone`, `order_status`,
`site_name`, `order_url` and `language`.

**What happens if the API is down?**
The row stays in the log and the queue retries it with the growing wait you configured. The
order itself is never blocked.

**Are messages deleted?**
No. The log is the audit trail; delete rows by hand if you want them gone.

**Is the token ever written to the log?**
No. The token is only used to build the request; the log stores the text, the recipient and
the service's answer.
