<?php

namespace Cedro\Plumeria\Classes\Sorting;

use Cedro\Plumeria\Classes\Config;
use Cedro\Plumeria\Classes\Contracts\CustomCatalogSortingInterface;
use Illuminate\Support\Facades\DB;

class CustomCatalogNumSortingByProperty implements CustomCatalogSortingInterface
{
    private string $linksTable;
    private string $propertiesTable;
    private string $valuesTable;
    private ?int $propertyID;
    private string $sortDirection;
    public function __construct(string $propertyCode, ?string $sortDirection)
    {
        $this->setTables();
        $this->setPropertyID($propertyCode);
        $this->setSortDirection($sortDirection);
    }

    function getProductsIDs(): array
    {
        return DB::table("$this->linksTable as links")
            ->join("$this->valuesTable as values", 'links.value_id', '=', 'values.id')
            ->where('property_id', $this->propertyID)
            ->select('product_id')
            ->orderByRaw("CAST(values.value AS int) $this->sortDirection")
            ->get()
            ->pluck('product_id')
            ->toArray();
    }

    private function setPropertyID(string $propertyCode): void
    {
        $this->propertyID = DB::table($this->propertiesTable)
            ->select('id')
            ->where('code', $propertyCode)
            ->first()
            ?->id;
    }

    private function setSortDirection(?string $sortDirection): void
    {
        if (is_string($sortDirection)) {
            $sortDirection = mb_strtoupper($sortDirection);
        }

        $sortDirection = in_array($sortDirection, ['ASC', 'DESC']) ? $sortDirection : 'ASC';

        $this->sortDirection = $sortDirection;
    }

    private function setTables(): void
    {
        $this->linksTable = Config::SHOPAHOLIC_PROPERTIES_VALUE_LINKS_TABLE;
        $this->propertiesTable = Config::SHOPAHOLIC_PROPERTIES_TABLE;
        $this->valuesTable = Config::SHOPAHOLIC_PROPERTIES_VALUES_TABLE;
    }
}
