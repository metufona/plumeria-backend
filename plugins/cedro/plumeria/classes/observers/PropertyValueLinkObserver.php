<?php

namespace Cedro\Plumeria\Classes\observers;

use Cedro\Plumeria\Classes\Config;
use Cedro\Plumeria\Classes\Sorting\CustomCatalogSorting;
use Illuminate\Support\Facades\DB;
use Lovata\PropertiesShopaholic\Models\PropertyValueLink;
use Lovata\Shopaholic\Classes\Store\ProductListStore;

class PropertyValueLinkObserver
{
    private array $customSortProperties;
    public function __construct()
    {
        $this->setCustomSortProperties();
    }

    private function setCustomSortProperties(): void
    {
        $this->customSortProperties = DB::table(Config::SHOPAHOLIC_PROPERTIES_TABLE)
            ->select(['code', 'id'])
            ->whereIn('code', CustomCatalogSorting::SORTING_BY_PROPERTY)
            ->get()
            ->pluck('code', 'id')
            ->toArray();
    }

    private function controlCustomSortingCache(int $propertyID): void
    {
        if ($this->isCustomSortPropertyAffected($propertyID)) {
            $propertyCode = $this->customSortProperties[$propertyID];
            $this->clearSortingCache($propertyCode);
        }
    }

    public function created(PropertyValueLink $propertyValueLink): void
    {
        $this->controlCustomSortingCache($propertyValueLink->property_id);
    }

    public function deleted(PropertyValueLink $propertyValueLink): void
    {
        $this->controlCustomSortingCache($propertyValueLink->property_id);
    }

    public function updated(PropertyValueLink $propertyValueLink): void
    {
        $this->controlCustomSortingCache($propertyValueLink->property_id);
    }

    private function clearSortingCache(string $propertyCode): void
    {
        $productListStore = ProductListStore::instance();
        $productListStore->sorting->clear("$propertyCode|asc");
        $productListStore->sorting->clear("$propertyCode|desc");
    }

    private function isCustomSortPropertyAffected(int $propertyID): bool
    {
        return in_array($propertyID, array_keys($this->customSortProperties));
    }
}
