<?php

namespace Cedro\Plumeria\Classes\Helpers;

use Lovata\FilterShopaholic\Classes\Collection\FilterPropertyCollection;

class CatalogFiltersHelper
{
    public static function getAppliedFilters(?FilterPropertyCollection $properties, string $uri): array
    {
        if (!isset($properties) || $properties->count() === 0 || $uri === '') {
            return [];
        }

        $appliedFiltersByCodes = self::parseAppliedFilters($uri, $properties->pluck('code'));

        if (count($appliedFiltersByCodes) === 0) {
            return [];
        }

        return self::changeKeysFromCodesToIDs($appliedFiltersByCodes, self::getPropertiesCodesIDs($properties));
    }

    private static function changeKeysFromCodesToIDs(array $appliedFiltersByCodes, array $codesIDs): array
    {
        $result = [];

        foreach ($appliedFiltersByCodes as $code => $arValue) {
            $id = $codesIDs[$code] ?? null;

            if (!isset($id)) {
                continue;
            }

            $result[$id] = $arValue;
        }

        return $result;
    }

    private static function getPropertiesCodesIDs(FilterPropertyCollection $properties): array
    {
        $result = [];

        foreach ($properties as $property) {
            $result[$property->code] = $property->id;
        }

        return $result;
    }

    private static function parseAppliedFilters(string $uri, array $allowedCodes): array
    {
        $query = parse_url($uri, PHP_URL_QUERY);
        parse_str($query, $arQuery);

        $appliedFilters = array_filter(
            $arQuery,
            fn($value, $key) => ($value !== '') && in_array($key, $allowedCodes),
            ARRAY_FILTER_USE_BOTH
        );

        if (empty($appliedFilters)) {
            return [];
        }

        return array_map(fn($value) => is_array($value) ? $value : explode('-or-', $value), $appliedFilters);
    }
}
