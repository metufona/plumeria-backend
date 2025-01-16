<?php namespace Cedro\Plumeria\Models;

use Model;

/**
 * Model
 */
class Subscriber extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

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
