<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\Feedback as FeedbackModel;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use October\Rain\Exception\AjaxException;
use Validator;

/**
 * Feedback Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class Feedback extends ComponentBase
{
    private string $componentNamespace;
    private array $validationRules;

    public function componentDetails(): array
    {
        return [
            'name' => 'Feedback Component',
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

    /**
     * @throws AjaxException
     */
    public function onFormSubmit(): array
    {
        $this->initLazyProperties();

        $data = post();
        $validation = Validator::make($data, $this->validationRules);

        if ($validation->fails()) {
            throw new AjaxException(['message' => __("{$this->componentNamespace}::lang.feedback_form.error")]);
        }

        $data['request_page'] = Request::path();

        FeedbackModel::create($data);

        return ['message' => __("{$this->componentNamespace}::lang.feedback_form.success")];
    }

    private function initLazyProperties(): void
    {
        $this->componentNamespace = 'cedro.plumeria';

        $this->validationRules = [
            'date_in' => 'date',
            'date_out' => 'date',
            'name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required|min:7|max:25',
            'message' => 'max:5000',
            '_token' => ['required', Rule::in(Session::token())]
        ];
    }
}
