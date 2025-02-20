<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\Cookie;
use Cms\Classes\ComponentBase;
use October\Rain\Database\Collection;

/**
 * CookiePolicy Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CookiePolicy extends ComponentBase
{
    public ?Collection $items;

    public function componentDetails(): array
    {
        return [
            'name' => 'Cookie Policy Component',
            'description' => 'No description provided yet...'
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
        $this->items = Cookie::active()->orderBy('order', 'asc')->get();
    }
}
