<?php namespace Whats360\Mall\Classes;

use OFFLINE\Mall\Models\Order;
use OFFLINE\Mall\Models\OrderState;
use Whats360\OrderAlerts\Classes\Dispatcher;
use Whats360\OrderAlerts\Classes\Events;
use Whats360\OrderAlerts\Models\Settings;

final class OrderAlert
{
    public static function state(Order $order): ?OrderState
    {
        return $order->order_state()->first();
    }

    public static function mappedEvent(Order $order): ?string
    {
        $state = self::state($order);
        $map = Settings::statusMap();
        foreach (['mall:id:' . $order->order_state_id, 'mall:flag:' . strtolower(trim((string) $state?->flag)), 'mall:name:' . strtolower(trim((string) $state?->name))] as $key) {
            if (isset($map[$key]) && $map[$key] !== Events::ORDER_CREATED) {
                return $map[$key];
            }
        }
        return null;
    }

    public static function send(string $event, Order $order): void
    {
        Dispatcher::dispatch($event, self::data($order));
    }

    public static function data(Order $order): array
    {
        $fields = is_array($order->custom_fields) ? $order->custom_fields : [];
        $user = $order->customer?->user;
        $contact = is_array($user?->whats360_mall_contact) ? $user->whats360_mall_contact : [];
        $phone = '';
        foreach ([$fields['whats360_phone'] ?? null, $contact['phone'] ?? null, $user?->phone] as $candidate) {
            if (is_string($candidate) && preg_match('/^\+?[0-9][0-9 ().-]{5,23}[0-9]$/D', trim($candidate))) {
                $phone = trim($candidate);
                break;
            }
        }
        $currency = is_array($order->currency) ? $order->currency : [];
        $decimals = min(6, max(0, (int) ($currency['decimals'] ?? 2)));
        $attributes = $order->getAttributes();
        $state = self::state($order);
        return [
            'order_number' => (string) $order->order_number,
            'order_total' => number_format(((int) ($attributes['total_post_taxes'] ?? 0)) / (10 ** $decimals), $decimals, '.', ''),
            'order_currency' => (string) ($currency['code'] ?? ''),
            'customer_name' => trim((string) ($order->customer?->name ?? '')),
            'phone' => $phone,
            'order_status' => trim((string) ($state?->name ?: $state?->flag)),
            'site_name' => (string) (config('app.name') ?: 'October CMS'),
            'order_url' => '',
            'language' => (string) ($order->lang ?: app()->getLocale()),
        ];
    }
}
