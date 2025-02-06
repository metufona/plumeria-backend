<?php

namespace Cedro\Plumeria\Classes\handlers;

use Lovata\PropertiesShopaholic\Models\PropertyValue;
use Lovata\PropertiesShopaholic\Models\PropertyValueLink;
use October\Rain\Events\Dispatcher;

class TestSubscriber
{
    public function updated(PropertyValueLink $propertyValueLink)
    {
        \Log::debug($propertyValueLink->property_id);
    }
}
