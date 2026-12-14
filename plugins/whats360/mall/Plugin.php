<?php namespace Whats360\Mall;

use Event;
use OFFLINE\Mall\Classes\PaymentState\RefundedState;
use OFFLINE\Mall\Models\Order;
use OFFLINE\Mall\Models\OrderState;
use RainLab\User\Models\User;
use System\Classes\PluginBase;
use Whats360\Mall\Classes\OrderAlert;
use Whats360\OrderAlerts\Classes\Events;

class Plugin extends PluginBase
{
    public $require = ['Whats360.OrderAlerts', 'OFFLINE.Mall', 'RainLab.User'];

    public function pluginDetails(): array
    {
        return ['name' => 'Whats360 Order Alerts for OFFLINE Mall',
            'description' => 'OFFLINE Mall adapter for Whats360 Order Alerts.',
            'author' => 'Whats360', 'icon' => 'icon-shopping-cart', 'homepage' => 'https://whats360.live'];
    }

    public function boot(): void
    {
        User::extend(function ($model): void {
            $model->addJsonable('whats360_mall_contact');
        });
        Event::listen('backend.form.extendFields', function ($form): void {
            if (!$form->model instanceof User || $form->isNested) {
                return;
            }
            if (!$form->getController() instanceof \RainLab\User\Controllers\Users) {
                return;
            }
            $form->addTabFields(['whats360_mall_contact[phone]' => [
                'label' => 'Whats360 recipient phone (OFFLINE Mall)',
                'tab' => 'Whats360', 'type' => 'text',
                'comment' => 'Use only the verified, opted-in WhatsApp recipient for this account.',
            ]]);
        });
        Event::listen('mall.order.created', fn ($order) => $order instanceof Order ? OrderAlert::send(Events::ORDER_CREATED, $order) : null);
        Event::listen('mall.order.state.changed', function ($order): void {
            if (!$order instanceof Order || (string) $order->order_state_id === (string) $order->getOriginal('order_state_id')) {
                return;
            }
            $key = OrderAlert::mappedEvent($order);
            if ($key === null && OrderAlert::state($order)?->flag === OrderState::FLAG_CANCELLED) {
                $key = Events::ORDER_CANCELLED;
            }
            if ($key !== null) {
                OrderAlert::send($key, $order);
            }
        });
        Event::listen('mall.order.shipped', fn ($order) => $order instanceof Order ? OrderAlert::send(Events::ORDER_SHIPPED, $order) : null);
        Event::listen('mall.order.payment_state.changed', function ($order): void {
            if ($order instanceof Order && $order->payment_state === RefundedState::class && $order->getOriginal('payment_state') !== RefundedState::class) {
                OrderAlert::send(Events::ORDER_REFUNDED, $order);
            }
        });
    }
}
