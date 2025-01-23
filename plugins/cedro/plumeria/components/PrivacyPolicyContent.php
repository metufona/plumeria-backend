<?php namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\PrivacyPolicy;
use Cms\Classes\ComponentBase;
use October\Rain\Database\Collection;

/**
 * PrivacyPolicyContent Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class PrivacyPolicyContent extends ComponentBase
{
    public ?Collection $items;

    public function componentDetails(): array
    {
        return [
            'name' => 'Privacy Policy Content Component',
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
        $this->items = PrivacyPolicy::active()->orderBy('order', 'asc')->get();
    }
}
