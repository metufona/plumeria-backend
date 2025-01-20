<?php namespace Cedro\Plumeria\Models;

use Model;

/**
 * Model
 */
class Feedback extends Model
{
    use \October\Rain\Database\Traits\Validation;


    /**
     * @var string table in the database used by the model.
     */
    public $table = 'cedro_plumeria_feedback';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

}
