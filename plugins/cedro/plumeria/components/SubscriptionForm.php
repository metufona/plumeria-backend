<?php

namespace Cedro\Plumeria\Components;

use Cms\Classes\ComponentBase;
use ValidationException;
use Validator;

/**
 * SubscriptionForm Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class SubscriptionForm extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Subscription Form Component',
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

    public function onFormSubmit()
    {
        $data = post();

        $validation = Validator::make($data, ['email' => 'required|email|unique:cedro_plumeria_subscribers']);

        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

        return [
            'status' => 'ok',
            'message' => 'Ответ от сервера'
        ];
    }
}
