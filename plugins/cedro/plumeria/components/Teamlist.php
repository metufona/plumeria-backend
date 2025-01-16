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
    public ?Collection $items;
    public string $dataAnimation;
    public bool $showTeamPhoto;

    public function componentDetails(): array
    {
        return [
            'name' => 'Teamlist Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties(): array
    {
        return [
            'dataAnimation' => [
                'title' => 'Data animation',
                'description' => 'Section tag data-animation attribute value',
                'default' => ''
            ],
        ];
    }

    public function onRender(): void
    {
        $this->dataAnimation = $this->property('dataAnimation') ?? '';
        $this->showTeamPhoto = $this->property('showTeamPhoto') ?? false;
    }

    public function onRun(): void
    {
        $this->items = Team::active()->orderBy('order', 'asc')->get();
    }
}
