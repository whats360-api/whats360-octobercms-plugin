<?php namespace Whats360\OrderAlerts\Controllers;

use Backend\Classes\Controller;

/**
 * The message log. Read only: there is no form here and nothing to delete by
 * hand, because a log that can be edited cannot be trusted.
 */
class Messages extends Controller
{
    public $implement = ['Backend.Behaviors.ListController'];

    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = ['whats360.order_alerts.manage'];
}
