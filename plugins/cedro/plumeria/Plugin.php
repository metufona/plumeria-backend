<?php

namespace Cedro\Plumeria;

use Cedro\Plumeria\Classes\CatalogLabelsHelper;
use Cedro\Plumeria\Components\AboutTeamList;
use Cedro\Plumeria\Components\CatalogSorting;
use Cedro\Plumeria\Components\CurrencyPicker;
use Cedro\Plumeria\Components\FaqList;
use Cedro\Plumeria\Components\Feedback;
use Cedro\Plumeria\Components\PrivacyPolicyContent;
use Cedro\Plumeria\Components\ServicesSlider;
use Cedro\Plumeria\Components\SubscriptionForm;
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
            CatalogSorting::class => 'CatalogSorting',
            CurrencyPicker::class => 'currencyPicker',
            FaqList::class => 'faqList',
            Feedback::class => 'feedback',
            PrivacyPolicyContent::class => 'PrivacyPolicyContent',
            ServicesSlider::class => 'servicesSlider',
            SubscriptionForm::class => 'subscriptionForm',
            Teamlist::class => 'teamlist',
        ];
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }

    public function registerMarkupTags(): array
    {
        return [
            'functions' => [
                'getLabels' => [CatalogLabelsHelper::class, 'getLabels'],
            ],
        ];
    }
}
