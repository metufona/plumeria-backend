<?php

namespace Cedro\Plumeria\Classes\Sorting;

use Cedro\Plumeria\Classes\Contracts\CustomCatalogSortingInterface;

class CustomCatalogSorting implements CustomCatalogSortingInterface
{
    public const SORTING_BY_PROPERTY = ['area', 'bedrooms'];

    public static function create(string $sortCode, string $separator = '|'): CustomCatalogSortingInterface
    {
        [$sortName, $sortDirection] = self::explodeSortCode($sortCode, $separator);

        return match (true) {
            self::isSortingByNumProperty($sortName) => new CustomCatalogNumSortingByProperty($sortName, $sortDirection),
            default => new CustomCatalogSorting(),
        };
    }

    private static function explodeSortCode(string $sortCode, string $separator = '|'): array
    {
        $sortParams = explode($separator, $sortCode);
        $sortParams = array_filter($sortParams);
        $sortParams = array_values($sortParams);
        return array_pad($sortParams, 2, null);
    }

    private static function isSortingByNumProperty(string $sortName): bool
    {
        return in_array($sortName, self::SORTING_BY_PROPERTY);
    }

    public function getProductsIDs(): array
    {
        return [];
    }
}
