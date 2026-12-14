<?php namespace Whats360\OrderAlerts\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

/**
 * The in-plugin usage guide. It ships with the plugin so a store owner can read
 * what every setting does without leaving the backend.
 */
class Guide extends Controller
{
    public $requiredPermissions = ['whats360.order_alerts.manage'];

    public $pageTitle = 'دليل Whats360 Order Alerts';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Whats360.OrderAlerts', 'whats360-orderalerts', 'guide');
    }

    public function index()
    {
    }
}
