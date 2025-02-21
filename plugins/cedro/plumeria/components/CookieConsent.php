<?php

namespace Cedro\Plumeria\Components;

use Cedro\SiteSettings\Models\SiteSetting;
use Cms\Classes\ComponentBase;
use Cookie;
use Illuminate\Http\RedirectResponse;
use Redirect;
use Request;

/**
 * CookieConsent Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CookieConsent extends ComponentBase
{
    private int $expiresInMinutes;

    public function __construct()
    {
        parent::__construct();
        $this->expiresInMinutes = (int)SiteSetting::get('cookie_choice_expiration_time', 10_080);
    }

    public function componentDetails(): array
    {
        return [
            'name' => 'Cookie Consent Component',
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

    public function onAccept(): void
    {
        Cookie::queue('cookie_rejected', false, $this->expiresInMinutes);
    }

    public function onReject(): RedirectResponse
    {
        Cookie::queue('cookie_rejected', true, $this->expiresInMinutes);
        return Redirect::to(Request::fullUrl());
    }
}
