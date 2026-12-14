# OFFLINE Mall screen and action reference

Tested on October CMS **4.4.15**, OFFLINE Mall **3.8.49**, and Whats360 Mall **1.0.0**.

## Install and open the backend

Install OFFLINE Mall, its RainLab dependencies, and Whats360 Order Alerts first. Extract this ZIP at the October root, then run `php artisan october:migrate`. The migration adds a nullable recipient field to the RainLab users table. Configure a currency and a `NEW` order state in Mall. If the upstream Mall migration reports that no currency is configured, set a default currency before retrying.

## Orders and users

![Mall orders](../../images/mall-orders.png)

**Orders → Orders** shows order number, customer, email, creation date, grand total, order status, payment status and shipment status. Search and the **Status**, **Payment status**, **Shipping pending**, and **Created at** filters change only the list. Updating an order's status or first shipping timestamp can trigger an alert. The **Discounts** and **Payments** menu items are provided by Mall, not this adapter.

![Recipient tab](../../images/mall-recipient.png)

Go to **Users → choose a user → Edit → Whats360**. **Whats360 recipient phone (OFFLINE Mall)** accepts the verified and opted-in destination. Enter it with the country code. **Save** stays on the form, **Save & Close** saves and exits, and **Cancel** leaves without saving. The trash icon is RainLab's user deletion control, not a clear-number action. To remove the stored number, clear the input and save. The order's programmatic `custom_fields.whats360_phone` wins, then this user field, then an extension's `user.phone` if present. The adapter does not extract a number from addresses or notes. A missing or rejected value produces `skipped`.

## Shared settings and events

**Settings → Whats360 Order Alerts** owns API token (never in URLs shared with people), device instance ID (not a phone), service base address (default `https://whats360.live/api/v1`), country code (replaces a leading local zero), Allow a local service address (isolated testing only), and timeout (20 seconds). **Send immediately** attempts inline; if off, the scheduler handles new deliveries. **Attempts per message** (default 3) includes the first attempt; **Minutes between attempts** (default 5) multiplies the number of attempts already made. `php artisan whats360:alerts:send --limit=25` works through due rows by internal ID. Check the queued destinations first. Exact duplicates can reuse an earlier queued or sent entry.

| Event | Mall trigger |
|---|---|
| Created | `mall.order.created` after creating an order from a cart. On by default. |
| Confirmed | Change to a mapped Mall order state. |
| Shipped | First shipment timestamp or a mapped order state. |
| Delivered | Change to a mapped order state. |
| Cancelled | Change to a mapped state or a state flagged `CANCELLED`. Mapping takes priority. |
| Refunded | `RefundedState` payment transition outside the checkout flow, or a mapped order state. The adapter never moves money. |

**Order status map** accepts `mall:id:2=order_confirmed`, `mall:flag:cancelled=order_cancelled`, or `mall:name:delivered=order_delivered`. Use your actual ID, flag or name. Priority is ID, flag, then name; matching is case-insensitive. Creation does not need mapping. Enable the corresponding event. Blank and malformed lines and comments are ignored. A repeated valid key uses its last value. **Save**, **Save & Close**, and **Cancel** have standard meanings; **Reset to Default** removes the saved base settings.

Use one template per event. Blank templates use the translated built-in text; known placeholders with no value become blank. Unknown placeholders remain visible. The seven supported placeholders are `{order_number}`, `{order_total}` (order currency precision, after tax), `{order_currency}`, `{customer_name}` (Mall customer), `{site_name}` (app name), `{order_status}` (Mall state name, then flag), and `{order_url}` (blank in this adapter).

## Log and in-plugin guide

![Mall alert log](../../images/mall-log.png)

**Whats360 → Message Log** is read-only, with 30 rows per page, latest ID first by default, and sortable column headers. Columns: ID, Queued at, Event, Order, Recipient, Status, Attempts, HTTP, Message, Reason. `queued` waits, `sent` is service acceptance, `failed` has exhausted attempts, and `skipped` has no usable destination. No resend or delete action is available. **Whats360 → Usage guide** explains shared settings and links to the Arabic PDF. The guide and log require the base manage permission.

On Dec 14, 2026 the isolated Mall installation created order 2 through the cart. Its creation alert was accepted at 20:33 Cairo, HTTP 200, one attempt. The account owner confirmed receipt separately in WhatsApp. Other log entries marked sent do not prove WhatsApp receipt.

## Troubleshooting and support

If the log is empty, check that the adapter is enabled, creation used the Mall cart flow, and that the event is enabled. For a mapping issue check the new state ID, `mall:` prefix and event switch. If `queued` stays unchanged, check October's scheduler and the next attempt time. For `failed` read Reason and HTTP before changing settings. For `skipped`, confirm the recipient sources in priority order. Report versions, event and HTTP code without sharing credentials or customer PII.
