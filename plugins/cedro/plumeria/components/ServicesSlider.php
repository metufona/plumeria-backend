<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\Service;
use Cms\Classes\ComponentBase;
use October\Rain\Database\Collection;

/**
 * ServicesSlider Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class ServicesSlider extends ComponentBase
{
    public ?Collection $items;

    public function componentDetails(): array
    {
        return [
            'name' => 'Services Slider',
            'description' => 'Services slider'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties(): array
    {
        return [];
    }

    public function onRun(): void
    {
        $this->items = Service::active()->orderBy('order', 'asc')->get();
    }
}
