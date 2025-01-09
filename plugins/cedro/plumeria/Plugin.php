<?php

namespace Cedro\Plumeria;

use Cedro\Plumeria\Components\CurrencyPicker;
use Cedro\Plumeria\Components\FaqList;
use Cedro\Plumeria\Components\Teamlist;
use System\Classes\PluginBase;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents(): array
    {
        return [
            CurrencyPicker::class => 'currencyPicker',
            FaqList::class => 'faqList',
            Teamlist::class => 'teamlist',
        ];
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
}
