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
