<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\CatalogSorting as CatalogSortingModel;
use Cms\Classes\ComponentBase;
use Cookie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection as LaravelCollection;
use Illuminate\Validation\Rule;
use Lang;
use October\Rain\Database\Collection;
use Redirect;
use Request;

/**
 * CatalogSorting Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CatalogSorting extends ComponentBase
{
    public string $currentSortCode;
    public string $currentSortLabel;
    public ?Collection $items;
    public ?LaravelCollection $sortCodes;

    public function __construct()
    {
        parent::__construct();
        $this->items = CatalogSortingModel::active()->orderBy('order', 'asc')->get();
        $this->sortCodes = $this->items?->pluck('code');
    }

    public function componentDetails(): array
    {
        return [
            'name' => 'Catalog Sorting Component',
            'description' => 'No description provided yet...'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties(): array
    {
        return [
            'currentSortCode' => [
                'title' => 'Current page currency',
                'description' => 'Current page currency',
            ],
        ];
    }

    public function onRender(): void
    {
        $this->currentSortCode = $this->property('currentSortCode', 'new');
        $this->currentSortLabel = CatalogSortingModel::active()
            ->where('code', $this->currentSortCode)
            ->first()
            ?->label ?? Lang::get('cedro.plumeria::lang.unsorted.by_default');
    }

    public function onSortChecked(): RedirectResponse
    {
        $sortCode = Request::validate(['code' => ['required', Rule::in($this->sortCodes)]])['code'];
        $newUri = Request::fullUrlWithQuery(['page' => null, 'sort' => $sortCode]);
        $cookie = Cookie::forever('catalog-sort', $sortCode);
        Cookie::queue($cookie);
        return Redirect::to($newUri);
    }
}
