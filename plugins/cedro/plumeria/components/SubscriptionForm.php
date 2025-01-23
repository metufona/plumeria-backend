<?php

namespace Cedro\Plumeria\Components;

use Cedro\Plumeria\Models\Subscriber;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use October\Rain\Exception\AjaxException;

use Validator;

/**
 * SubscriptionForm Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class SubscriptionForm extends ComponentBase
{
    private string $componentNamespace;
    public string $dataAnimation;
    private string $emailInputName;
    public string $extraClasses;
    private string $tableName;
    private string $tokenFieldName = '_token';
    private array $validationErrorMessages;
    private array $validationRules;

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
    public function defineProperties(): array
    {
        return [
            'extraClasses' => [
                'title' => 'Extra classes for wrapper',
                'description' => 'Extra classes for wrapper',
            ],
            'dataAnimation' => [
                'title' => 'Value of data-animation attribute',
                'description' => 'Value of data-animation attribute',
            ],
        ];
    }

    /**
     * @throws AjaxException
     */
    public function onFormSubmit(): array
    {
        $this->initLazyProperties();

        $data = post();
        trace_log($data);
        $validation = Validator::make($data, $this->validationRules, $this->validationErrorMessages);

        if ($validation->fails()) {
            $errors = $validation->errors()->toArray();
            throw new AjaxException(['message' => $this->getErrorMessage($errors)]);
        }

        $data['request_page'] = Request::path();

        Subscriber::create($data);
        return ['message' => __('cedro.plumeria::lang.subscription_form.success')];
    }

    private function initLazyProperties(): void
    {
        $componentNamespace = 'cedro.plumeria';
        $this->emailInputName = 'email';
        $this->componentNamespace = $componentNamespace;
        $this->tableName = 'cedro_plumeria_subscribers';

        $this->validationErrorMessages = [
            "{$this->emailInputName}.email" => __("{$componentNamespace}::lang.subscription_form.email.email"),
            "{$this->emailInputName}.required" => __("{$componentNamespace}::lang.subscription_form.email.required"),
            "{$this->emailInputName}.unique" => __("{$componentNamespace}::lang.subscription_form.email.unique"),
            "$this->tokenFieldName.in" => __("{$componentNamespace}::lang.subscription_form.token.in"),
            "$this->tokenFieldName.required" => __("{$componentNamespace}::lang.subscription_form.token.required"),
        ];

        $this->validationRules = [
            $this->emailInputName => "required|email|unique:{$this->tableName}",
            $this->tokenFieldName => ['required', Rule::in(Session::token())],
        ];
    }

    private function getErrorMessage(array $errors): string
    {
        $message = __("{$this->componentNamespace}::lang.subscription_form.error_occurred");
        $errorsMessages = [];

        foreach ($errors as $fieldErrors) {
            foreach ($fieldErrors as $fieldError) {
                $errorsMessages[] = $fieldError;
            }
        }

        $errorsMessage = implode(', ', $errorsMessages);

        return "$message $errorsMessage";
    }

    public function onRender(): void
    {
        $this->dataAnimation = $this->property('dataAnimation', '');
        $this->extraClasses = $this->property('extraClasses', '');
    }
}
