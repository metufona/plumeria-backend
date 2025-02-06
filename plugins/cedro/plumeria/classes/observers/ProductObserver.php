<?php

namespace Cedro\Plumeria\Classes\Observers;

use Cedro\Plumeria\Classes\Config;
use Illuminate\Support\Facades\DB;
use Lovata\Shopaholic\Models\Product;

class ProductObserver
{
    private array $searchFields = ['name'];
    private array $searchProperties = ['location-area'];

    public function created(Product $product): void
    {
        $this->updateSearchContent($product);
    }

    public function updated(Product $product): void
    {
        $this->updateSearchContent($product);
    }

    private function getFieldsKeyWords(Product $product): array
    {
        $keyWords = [];

        foreach ($this->searchFields as $searchField) {
            $keyWords[] = $product->$searchField ?? '';
        }

        return $this->unifyArrayElements($keyWords);
    }

    private function getPropertiesKeyWords(Product $product): array
    {
        $propertiesIDs = $this->getPropertiesIDs();
        $valuesTable = Config::SHOPAHOLIC_PROPERTIES_VALUES_TABLE;
        $valueLinksTable = Config::SHOPAHOLIC_PROPERTIES_VALUE_LINKS_TABLE;

        $propertiesData = DB::table("$valueLinksTable as links")
            ->join("$valuesTable as values", 'links.value_id', '=', 'values.id')
            ->where('product_id', $product->id)
            ->whereIn('property_id', $propertiesIDs)
            ->select(['values.value as value', 'values.label as label'])
            ->get();

        $propertiesLabels = $propertiesData->pluck('label')->toArray();
        $propertiesValues = $propertiesData->pluck('value')->toArray();

        $keyWords = array_merge($propertiesLabels, $propertiesValues);

        return $this->unifyArrayElements($keyWords);
    }

    private function getPropertiesIDs(): array
    {
        return DB::table(Config::SHOPAHOLIC_PROPERTIES_TABLE)
            ->whereIn('code', $this->searchProperties)
            ->select(['id'])
            ->get()
            ->pluck('id')
            ->toArray();
    }

    private function getSearchContent(Product $product): string
    {
        $keyWords = array_merge($this->getFieldsKeyWords($product), $this->getPropertiesKeyWords($product));
        $keyWords = $this->unifyArrayElements($keyWords);
        return implode(' ', $keyWords);
    }

    private function unifyArrayElements(array $array): array
    {
        $array = array_filter($array);
        $array = array_map(fn($item) => mb_strtolower($item), $array);
        return array_values(array_unique($array));
    }

    private function updateSearchContent(Product $product): void
    {
        $product->updateQuietly(['search_content' => $this->getSearchContent($product)]);
    }
}
