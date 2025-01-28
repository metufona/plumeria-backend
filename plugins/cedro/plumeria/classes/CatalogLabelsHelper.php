<?php

namespace Cedro\Plumeria\Classes;

use Cedro\Plumeria\Models\CardinalNumerals;
use Cedro\TwigExtension\Classes\StringHandler;
use Lovata\PropertiesShopaholic\Classes\Collection\PropertyCollection;
use Lovata\PropertiesShopaholic\Classes\Item\PropertyItem;

class CatalogLabelsHelper
{
    public static function getLabels(
        PropertyCollection $properties,
        bool $returnArray = true,
        string $delimiter = ' | '
    ): array|string {
        $result = [];
        $numeralsCollection = CardinalNumerals::all()->keyBy('code');

        foreach ($properties as $property) {
            if (!self::propertyHasValue($property)) {
                continue;
            }

            $result[] = match ($property->type) {
                'number' => self::formatNumberType($property, $numeralsCollection->get($property->code)),
                'select' => $property->property_value->getValueString(),
                default => $property->name,
            };
        }

        $result = array_filter($result);

        if ($returnArray) {
            return $result;
        }

        return implode($delimiter, $result);
    }

    private static function formatNumberType(PropertyItem $property, ?CardinalNumerals $numerals): string
    {
        if (isset($numerals)) {
            $arNumerals = [$numerals->one, $numerals->special, $numerals->many];
            $arNumerals = array_filter($arNumerals);
            return StringHandler::pluralize($property->property_value->getValueString(), $arNumerals);
        }

        $measure = $property->measure->name;
        if (is_string($measure) && $measure !== '') {
            return $property->property_value->getValueString() . $measure;
        }

        return $property->property_value->getValueString() . ' ' . $property->name;
    }

    private static function propertyHasValue(PropertyItem $property): bool
    {
        return ($property->property_value->getValueString() != 0);
    }
}
