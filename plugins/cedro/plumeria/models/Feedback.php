<?php

namespace Cedro\Plumeria\Models;

use Model;
use October\Rain\Database\Traits\Validation;

/**
 * Model
 */
class Feedback extends Model
{
    use Validation;

    protected $fillable = ['name', 'email', 'phone_number', 'message'];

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
