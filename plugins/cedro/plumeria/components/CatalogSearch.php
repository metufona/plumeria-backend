<?php

namespace Cedro\Plumeria\Components;

use Cms\Classes\ComponentBase;
use Illuminate\Http\RedirectResponse;
use Redirect;
use Request;

/**
 * CatalogSearch Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CatalogSearch extends ComponentBase
{
    public ?bool $hasSearchText;
    public ?string $searchText;

    public function componentDetails(): array
    {
        return [
            'name' => 'Catalog Search Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties(): array
    {
        return [
            'hasSearchText' => [
                'title' => 'Наличие поискового запроса',
                'description' => 'Наличие поискового запроса',
                'default' => false,
            ],
            'searchText' => [
                'title' => 'Текст поискового запроса',
                'description' => 'Текст по которому проводился запрос',
                'default' => '',
            ],
        ];
    }

    public function onRender(): void
    {
        $this->hasSearchText =  $this->property('hasSearchText', false);
        $this->searchText =  $this->property('searchText', '');
    }

    public function onClear(): RedirectResponse
    {
        $newUri = Request::fullUrlWithoutQuery('search');
        return Redirect::to($newUri);
    }

    public function onSubmit(): RedirectResponse
    {
        $searchText = Request::validate(['search' => 'required|string|min:3'])['search'];
        $newUri = Request::fullUrlWithQuery(['search' => $searchText]);
        return Redirect::to($newUri);
    }
}
