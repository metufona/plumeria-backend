<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\Currency;
use Cms\Classes\ComponentBase;
use Cookie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use October\Rain\Database\Collection;
use Request;

use function Psy\debug;

/**
 * CurrencySwitcher Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CurrencyPicker extends ComponentBase
{
    public $currencies;
    public string $type;

    public function componentDetails(): array
    {
        return [
            'name' => 'Currency Picker',
            'description' => 'Currency switch on the site'
        ];
    }

    /**
     * @link https://docs.octobercms.com/3.x/element/inspector-types.html
     */
    public function defineProperties(): array
    {
        return [
            'currentCurrency' => [
                'title' => 'Current page currency',
                'description' => 'Current page currency',
                'default' => 'USD'
            ],
            'type' => [
                'title' => 'Type of picker markup',
                'description' => 'Type of picker markup - regular or modal',
            ],
        ];
    }

    private function getCurrencies(): ?Collection
    {
        return $currencies = Currency::active()->get();
    }

    public function onCurrencyButtonClick(): RedirectResponse
    {
        $currencies = $this->getCurrencies()->select('code')->flatten()->unique()->toArray();
        $data = Request::validate(['code' => ['required', Rule::in($currencies)]]);
        $cookie = Cookie::forever('currency', $data['code']);
        Cookie::queue($cookie);
        return back();
    }

    public function onRender(): void
    {
        $this->type = $this->property('type');
    }

    public function onRun(): void
    {
        if (!isset($this->page['currencies'])) {
            $this->page['currencies'] = $this->getCurrencies();
        }
    }
}
