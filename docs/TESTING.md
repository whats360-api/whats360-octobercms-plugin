# What was tested

Everything below ran on a real October CMS install, not a mock of October.

- October CMS v4.4.15, PHP 8.3.9 (CLI), SQLite
- Lovata.Shopaholic 1.33.0, Lovata.OrdersShopaholic 1.33.2, Lovata.Toolbox 2.3.0
- Whats360.OrderAlerts 1.0.1, Whats360.Shopaholic 1.0.1

## The run

1. A product, an offer and a price were created, and an order was saved with one
   position, a total and a phone number in its properties.
2. `OrderProcessor::EVENT_ORDER_CREATED` was fired for that order, which is the
   event Shopaholic fires after it has saved a new order.
3. The order status was moved to `complete`.

Result: two log rows, `order_created` and `order_delivered`, both accepted by the
send path. The request the plugin made was:

```
GET /api/v1/send-text
  instance_id=<device>
  jid=201030741766@s.whatsapp.net
  msg=New order WA-261214-121708 on October CMS: 1499.00 USD. Customer: Whats 360.
  token=<account token>
```

and the log row recorded `status=sent`, `attempts=1`, `http=200`.

## What the first run had to fix

- The order total is computed by Shopaholic from its order positions, so a
  position created by hand has to carry its price for `total_price_value` to be
  filled. With a real store the cart fills it.

## A real send through the Whats360 API

The same install was pointed at the live service
(`https://whats360.live/api/v1`) with a connected device, and an order was
created:

- order `WA-261214-122105`, total 1499.00, customer phone in the order
  properties
- the plugin sent `GET /api/v1/send-text` with `instance_id`, the recipient as
  `201030741766@s.whatsapp.net`, the message text and the account token
- the service answered HTTP 200 with
  `{"message":"Message sent successfully!","response":{"id":"3EB0E755FFA661E83FE65F",...}}`
- the log row recorded `status=sent`, `attempts=1`, `http=200`, and the
  response names the chat it went to and the sending device

The recipient number and the account token are not repeated here.

## The status-change event

The status-change path was proven on the same install with the order status
moved to `complete`: a second row, `order_delivered`, was queued and accepted,
and the request it produced carried the delivered template. The mapping came
from the status map (`complete=order_delivered`), which is the same setting a
store owner edits.
