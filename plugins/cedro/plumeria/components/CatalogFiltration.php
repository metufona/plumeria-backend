<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Classes\Helpers\CatalogFiltersHelper;
use Cedro\TwigExtension\Classes\StringHandler;
use Cms\Classes\ComponentBase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Lovata\Shopaholic\Classes\Collection\ProductCollection;
use Lovata\Shopaholic\Classes\Item\CategoryItem;
use October\Rain\Exception\AjaxException;
use Redirect;
use Request;

/**
 * CatalogFiltration Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CatalogFiltration extends ComponentBase
{
    private array $priceKeys = ['price_from', 'price_to'];
    private array $countWords = ['en' => ['object', 'objects'], 'ru' => ['объект', 'объекта', 'объектов']];

    public function componentDetails()
    {
        return [
            'name' => 'Catalog Filtration Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties()
    {
        return [];
    }

    public function onInputChanges(): array
    {
        return ['.js-catalog-wrapper' => $this->renderPartial('page/catalog/ajax/catalog-wrapper')];
    }

    public function onModalInputChanges(): array
    {
        $data = Request::validate([
            'categoryID' => 'required|numeric',
            'lang' => ['required', Rule::in(['ru', 'en'])],
            'query' => 'string',
        ]);

        $queryString = '?' . ltrim(urldecode($data['query']), '?');
        $arPrices = $this->getPrices($queryString);
        $searchText = $this->getSearchText($queryString);

        $filterProperties = CategoryItem::make($data['categoryID'])->product_filter_property;
        $appliedFilters = CatalogFiltersHelper::getAppliedFilters($filterProperties, $queryString);

        $items = ProductCollection::make()->category($data['categoryID'])->active();

        if ($searchText !== '') {
            $items->search($searchText);
        }

        if (!empty($appliedFilters)) {
            $items->filterByProperty($appliedFilters, $filterProperties);
        }

        if (!empty($arPrices)) {
            $items->filterByPrice($arPrices['price_from'] ?? 0, $arPrices['price_to'] ?? PHP_INT_MAX);
        }

        \Log::debug($items->count());

        return ['countText' => StringHandler::pluralize($items->count(), $this->countWords[$data['lang']])];
    }

    /**
     * @throws AjaxException
     */
    public function onModalFiltersFormSubmit(): RedirectResponse
    {
        $categoryID = input('category_id');

        if (!is_numeric($categoryID)) {
            throw new AjaxException();
        }

        $queryString = $this->buildQueryString(post());

        return Redirect::to(Request::url() . $queryString);
    }

    private function getPrices(string $queryString): array
    {
        parse_str($queryString, $arQuery);

        $arPrices = array_filter(
            $arQuery,
            fn($value, $key) => in_array($key, $this->priceKeys),
            ARRAY_FILTER_USE_BOTH
        );

        if (empty($arPrices)) {
            return [];
        }

        $arPricesKeys = array_keys($arPrices);
        $arPrices = array_map([$this, 'formatPriceValuesCallback'], $arPrices, $arPricesKeys);

        return array_combine($arPricesKeys, $arPrices);
    }

    private function formatPriceValuesCallback(array|string $value, string $key): array|string
    {
        if (is_string($value) && in_array($key, $this->priceKeys)) {
            return preg_replace('|\D|su', '', $value);
        }

        return $value;
    }

    private function getSearchText(string $queryString): string
    {
        parse_str($queryString, $arQuery);
        return $arQuery['search'] ?? '';
    }

    private function buildQueryString(array $data): string
    {
        $filterPropertiesCodes = CategoryItem::make($data['category_id'])->product_filter_property
            ->pluck('code');
        $allowableParams = array_merge(['search'], $this->priceKeys, $filterPropertiesCodes);

        $initialPriceFrom = $data['init_price_from'] ?? null;
        $initialPriceTo = $data['init_price_to'] ?? null;

        $arQuery = array_filter(
            $data,
            fn($value, $key) => in_array($key, $allowableParams),
            ARRAY_FILTER_USE_BOTH
        );
        unset($allowableParams, $categoryID, $filterPropertiesCodes, $incomingData);

        $arQueryKeys = array_keys($arQuery);
        $arQuery = array_map([$this, 'formatPriceValuesCallback'], $arQuery, $arQueryKeys);
        $arQuery = array_map(fn ($value) => is_array($value) ? implode('-or-', $value) : $value, $arQuery);
        $arQuery = array_combine($arQueryKeys, $arQuery);
        $arQuery = $this->excludeNotChangedPrices($arQuery, $initialPriceFrom, $initialPriceTo);

        return empty($arQuery) ? '' : '?' . http_build_query($arQuery);
    }

    private function excludeNotChangedPrices(array $arQuery, mixed $initialPriceFrom, mixed $initialPriceTo): array
    {
        $queryPriceFrom = $arQuery['price_from'] ?? null;
        $queryPriceTo = $arQuery['price_to'] ?? null;

        if (is_numeric($queryPriceFrom) && is_numeric($initialPriceFrom) && $queryPriceFrom == $initialPriceFrom) {
            unset($arQuery['price_from']);
        }

        if (is_numeric($queryPriceTo) && is_numeric($initialPriceTo) && $queryPriceTo == $initialPriceTo) {
            unset($arQuery['price_to']);
        }

        return $arQuery;
    }
}
