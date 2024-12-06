<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\QuestionAnswer;
use Cedro\SiteSettings\Models\SiteSetting;
use Cms\Classes\ComponentBase;
use October\Rain\Database\Collection;

/**
 * FaqList Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class FaqList extends ComponentBase
{
    public int $initiallyDisplayedItemsNum;

    public ?Collection $items;

    public bool $showMore;

    public function componentDetails(): array
    {
        return [
            'name' => 'Faq List Component',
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
        $this->items = QuestionAnswer::active()->orderBy('order', 'asc')->get();
        $this->initiallyDisplayedItemsNum = SiteSetting::get('faq_elements_init_display', 7);
        $this->showMore = (count($this->items) > $this->initiallyDisplayedItemsNum);
    }
}
