<?php namespace Whats360\OrderAlerts\Classes;

/**
 * The six order events this plugin knows. The keys match the Whats360 plugins
 * for Joomla, VirtueMart, WordPress and the rest, so a store that moves
 * between platforms keeps the same words in its settings.
 */
final class Events
{
    const ORDER_CREATED   = 'order_created';
    const ORDER_CONFIRMED = 'order_confirmed';
    const ORDER_SHIPPED   = 'order_shipped';
    const ORDER_DELIVERED = 'order_delivered';
    const ORDER_CANCELLED = 'order_cancelled';
    const ORDER_REFUNDED  = 'order_refunded';

    public static function all(): array
    {
        return [
            self::ORDER_CREATED,
            self::ORDER_CONFIRMED,
            self::ORDER_SHIPPED,
            self::ORDER_DELIVERED,
            self::ORDER_CANCELLED,
            self::ORDER_REFUNDED,
        ];
    }

    public static function isKnown(string $sEventKey): bool
    {
        return in_array($sEventKey, self::all(), true);
    }

    /**
     * The switch that turns one event on: order_shipped becomes enable_shipped.
     * Only order_created is on after install.
     */
    public static function settingKey(string $sEventKey): string
    {
        return 'enable_' . str_replace('order_', '', $sEventKey);
    }
}
