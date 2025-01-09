<?php namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\Team;
use Cedro\SiteSettings\Models\SiteSetting;
use Cms\Classes\ComponentBase;
use October\Rain\Database\Collection;

/**
 * Teamlist Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Teamlist extends ComponentBase
{
    public int $initiallyDisplayedItemsNum;

    public ?Collection $items;

    public bool $showMore;
    
    public function componentDetails()
    {

        return [
            'name' => 'Teamlist Component',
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
    public function onRun(): void
    {
        $this->items = Team::active()->orderBy('order', 'asc')->get();
    }
}
