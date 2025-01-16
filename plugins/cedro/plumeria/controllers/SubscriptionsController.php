<?php

namespace Cedro\Plumeria\Controllers;

use Backend;
use Backend\Behaviors\FormController;
use Backend\Behaviors\ListController;
use BackendMenu;
use Backend\Classes\Controller;

class SubscriptionsController extends Controller
{
    public $implement = [
        FormController::class,
        ListController::class
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Cedro.Plumeria', 'plumeria', 'subscriptions');
    }
}
