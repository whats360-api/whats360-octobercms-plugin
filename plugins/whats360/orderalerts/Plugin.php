<?php namespace Whats360\OrderAlerts;

use Backend;
use System\Classes\PluginBase;
use Whats360\OrderAlerts\Console\SendQueue;
use Whats360\OrderAlerts\Models\Settings;

/**
 * Whats360 Order Alerts sends a WhatsApp message to the store when an order is
 * created or its status changes. The plugin never talks to a store plugin: a
 * small adapter dispatches an event key and the order data, and everything
 * else (templates, queue, retries, log) lives here.
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => 'Whats360 Order Alerts',
            'description' => 'Sends a WhatsApp message when an order is created or its status changes.',
            'author'      => 'Whats360',
            'icon'        => 'icon-comments',
            'homepage'    => 'https://whats360.live',
        ];
    }

    public function register()
    {
        $this->registerConsoleCommand('whats360.alerts.send', SendQueue::class);
    }

    public function registerPermissions()
    {
        return [
            'whats360.order_alerts.manage' => [
                'tab'   => 'Whats360',
                'label' => 'whats360.orderalerts::lang.permission.manage',
            ],
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label'       => 'Whats360 Order Alerts',
                'description' => 'API token, device, message templates and the order status map.',
                'category'    => 'Whats360',
                'icon'        => 'icon-comments',
                'class'       => Settings::class,
                'order'       => 500,
                'keywords'    => 'whatsapp whats360 order alert',
                'permissions' => ['whats360.order_alerts.manage'],
            ],
            'messages' => [
                'label'       => 'Whats360 Message Log',
                'description' => 'Every alert the plugin queued, with the answer the service gave.',
                'category'    => 'Whats360',
                'icon'        => 'icon-list',
                'url'         => Backend::url('whats360/orderalerts/messages'),
                'order'       => 510,
                'permissions' => ['whats360.order_alerts.manage'],
            ],
        ];
    }

    public function registerNavigation()
    {
        return [
            'whats360-orderalerts' => [
                'label' => 'Whats360',
                'url' => Backend::url('whats360/orderalerts/guide'),
                'icon' => 'icon-comments',
                'permissions' => ['whats360.order_alerts.manage'],
                'sideMenu' => [
                    'guide' => ['label' => 'Usage Guide', 'url' => Backend::url('whats360/orderalerts/guide'), 'icon' => 'icon-book'],
                    'messages' => ['label' => 'Message Log', 'url' => Backend::url('whats360/orderalerts/messages'), 'icon' => 'icon-list'],
                ],
            ],
        ];
    }

    public function registerSchedule($schedule)
    {
        $schedule->command('whats360:alerts:send')->everyMinute()->withoutOverlapping();
    }
}
