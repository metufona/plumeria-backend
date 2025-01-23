<?php

namespace Cedro\Plumeria\Models;

use Model;
use October\Rain\Database\Traits\Validation;

/**
 * Model
 */
class Subscriber extends Model
{
    use Validation;

    protected $fillable = ['email'];

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = [];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'cedro_plumeria_subscribers';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

}
