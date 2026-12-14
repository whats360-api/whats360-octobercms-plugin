<?php

return [
    'plugin' => [
        'name'        => 'Whats360 Order Alerts',
        'description' => 'Sends a WhatsApp message when an order is created or its status changes.',
    ],

    'permission' => [
        'manage' => 'Manage Whats360 order alert settings and read the message log',
    ],

    'settings' => [
        'connection'                 => 'Connection',
        'api_token'                  => 'API token',
        'api_token_comment'          => 'The account token from the Whats360 dashboard. It is never written to the log.',
        'device_id'                  => 'Device',
        'device_id_comment'          => 'The device id that sends the message, as it appears in the Whats360 dashboard.',
        'base_url'                   => 'Service address',
        'country_code'               => 'Country code',
        'country_code_comment'       => 'Added in front of a phone number that starts with 0. Leave empty to send the number as the store saved it.',
        'allow_local_endpoint'       => 'Allow a local service address',
        'allow_local_endpoint_comment' => 'Testing only. Lets the plugin reach http:// and a private host, which the send path refuses otherwise.',
        'timeout'                    => 'Timeout (seconds)',
        'delivery'                   => 'Delivery',
        'send_immediately'           => 'Send immediately',
        'send_immediately_comment'   => 'Try to send as soon as the order event happens. Off means the queue waits for the scheduler.',
        'max_attempts'               => 'Attempts per message',
        'retry_delay'                => 'Minutes between attempts',
        'retry_delay_comment'        => 'The wait grows with each attempt: 5 minutes means the second try is 10 minutes after the first.',
        'events'                     => 'Events',
        'templates'                  => 'Messages',
        'templates_comment'          => 'Placeholders: {order_number}, {order_total}, {order_currency}, {customer_name}, {site_name}, {order_status}, {order_url}. An empty box uses the built-in default.',
        'mapping'                    => 'Order status map',
        'status_map'                 => 'Store status to event',
        'status_map_comment'         => 'One per line, as code=event_key, for example: complete=order_delivered. A status with no line sends nothing.',
    ],

    'events' => [
        'order_created'   => 'Order created',
        'order_confirmed' => 'Order confirmed',
        'order_shipped'   => 'Order shipped',
        'order_delivered' => 'Order delivered',
        'order_cancelled' => 'Order cancelled',
        'order_refunded'  => 'Order refunded',
    ],

    'defaults' => [
        'order_created'   => 'New order {order_number} on {site_name}: {order_total} {order_currency}. Customer: {customer_name}.',
        'order_confirmed' => 'Order {order_number} is confirmed. Total {order_total} {order_currency}.',
        'order_shipped'   => 'Order {order_number} has shipped. Customer: {customer_name}.',
        'order_delivered' => 'Order {order_number} was delivered. Total {order_total} {order_currency}.',
        'order_cancelled' => 'Order {order_number} was cancelled. Customer: {customer_name}.',
        'order_refunded'  => 'Order {order_number} was refunded: {order_total} {order_currency}.',
    ],

    'log' => [
        'title'        => 'Whats360 Message Log',
        'description'  => 'Every alert the plugin queued, with the answer the service gave.',
        'empty'        => 'No message has been queued yet.',
        'id'           => 'ID',
        'created_at'   => 'Queued at',
        'event'        => 'Event',
        'order_number' => 'Order',
        'recipient'    => 'Recipient',
        'status'       => 'Status',
        'attempts'     => 'Attempts',
        'http_code'    => 'HTTP',
        'message'      => 'Message',
        'error'        => 'Reason',
    ],
];
