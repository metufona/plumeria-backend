<?php

namespace Cedro\Plumeria\Classes\Helpers;

use Cedro\Plumeria\Models\CardinalNumerals;
use Cedro\TwigExtension\Classes\StringHandler;
use Lovata\PropertiesShopaholic\Classes\Collection\PropertyCollection;
use Lovata\PropertiesShopaholic\Classes\Collection\PropertyValueCollection;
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
                'select' => self::getPropertyValueLabelsString($property->property_value),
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
        $value = $property->property_value->getValueString();

        if (isset($numerals)) {
            if ($value == -1) {
                return $numerals->extra1;
            }

            $arNumerals = [$numerals->one, $numerals->special, $numerals->many];
            $arNumerals = array_filter($arNumerals);
            return StringHandler::pluralize($value, $arNumerals);
        }

        $measure = $property->measure->name;
        if (is_string($measure) && $measure !== '') {
            return "{$value}{$measure}";
        }

        return "$value $property->name";
    }

    private static function propertyHasValue(PropertyItem $property): bool
    {
        return ($property->property_value->getValueString() != 0);
    }

    private static function getPropertyValueLabelsString(
        PropertyValueCollection $propertyValue,
        string $separator = ', '
    ): string {
        $labels = [];

        foreach ($propertyValue as $value) {
            $labels[] = $value?->label;
        }

        $labels = array_filter($labels);

        return implode($separator, $labels);
    }
}
