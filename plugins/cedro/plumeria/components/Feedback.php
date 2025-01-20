<?php

namespace Cedro\Plumeria\Components;

use Cms\Classes\ComponentBase;

/**
 * Feedback Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Feedback extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Feedback Component',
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

        $validation = Validator::make($data, ['поле' => 'правила']);

        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

        return [
            'status' => 'ok',
            'message' => 'Ответ от сервера'
        ];
    }
}
