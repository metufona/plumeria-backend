<?php namespace Cedro\Plumeria\Models;

use Model;
use Cedro\Plumeria\Classes\ActiveScopeTrait;
/**
 * Model
 */
class Team extends Model
{
    use ActiveScopeTrait;
    /**
     * @var bool timestamps are disabled.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'cedro_plumeria_team';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];
    public $attachOne = [
        'photo' => 'System\Models\File'
    ];

}
