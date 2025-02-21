<?php

namespace Cedro\Plumeria;

use Cedro\Plumeria\Classes\Helpers\CatalogFiltersHelper;
use Cedro\Plumeria\Classes\observers\ProductObserver;
use Cedro\Plumeria\Classes\observers\PropertyValueLinkObserver;
use Cedro\Plumeria\Classes\Sorting\CustomCatalogSorting;
use Cedro\Plumeria\Classes\Helpers\CatalogLabelsHelper;
use Cedro\Plumeria\Components\CatalogFiltration;
use Cedro\Plumeria\Components\CatalogPagination;
use Cedro\Plumeria\Components\CatalogSearch;
use Cedro\Plumeria\Components\CatalogSorting;
use Cedro\Plumeria\Components\CookieConsent;
use Cedro\Plumeria\Components\CookiePolicy;
use Cedro\Plumeria\Components\CurrencyPicker;
use Cedro\Plumeria\Components\FaqList;
use Cedro\Plumeria\Components\Feedback;
use Cedro\Plumeria\Components\PrivacyPolicyContent;
use Cedro\Plumeria\Components\ServicesSlider;
use Cedro\Plumeria\Components\SubscriptionForm;
use Cedro\Plumeria\Components\Teamlist;
use Event;
use Lovata\PropertiesShopaholic\Models\PropertyValueLink;
use Lovata\Shopaholic\Models\Product;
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
    public function boot(): void
    {
        Event::listen('shopaholic.sorting.get.list', function($sortingCode) {
             return CustomCatalogSorting::create($sortingCode)->getProductsIDs();
        });

        Product::observe(ProductObserver::class);
        PropertyValueLink::observe(PropertyValueLinkObserver::class);
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents(): array
    {
        return [
            CatalogFiltration::class => 'CatalogFiltration',
            CatalogPagination::class => 'CatalogPagination',
            CatalogSearch::class => 'CatalogSearch',
            CatalogSorting::class => 'CatalogSorting',
            CurrencyPicker::class => 'CurrencyPicker',
            CookieConsent::class => 'CookieConsent',
            CookiePolicy::class => 'CookiePolicy',
            FaqList::class => 'FaqList',
            Feedback::class => 'Feedback',
            PrivacyPolicyContent::class => 'PrivacyPolicyContent',
            ServicesSlider::class => 'ServicesSlider',
            SubscriptionForm::class => 'SubscriptionForm',
            Teamlist::class => 'TeamList',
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
                'getAppliedFilters' => [CatalogFiltersHelper::class, 'getAppliedFilters'],
                'getLabels' => [CatalogLabelsHelper::class, 'getLabels'],
            ],
        ];
    }
}
