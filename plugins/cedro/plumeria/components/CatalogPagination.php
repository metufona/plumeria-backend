<?php

namespace Cedro\Plumeria\Components;

use Cms\Classes\ComponentBase;

/**
 * CatalogPagination Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CatalogPagination extends ComponentBase
{
    public function componentDetails(): array
    {
        return [
            'name' => 'Catalog Pagination Component',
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

    public function onShowMore(): array
    {
        return [
            '@.catalog-section__grid' => $this->renderPartial('page/catalog/ajax/catalog-items'),
            '=.catalog-section__pagination-box' => $this->renderPartial('page/catalog/pagination'),
        ];
    }
}
