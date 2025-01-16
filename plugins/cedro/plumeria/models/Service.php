<?php namespace Cedro\Plumeria\Models;

use Cedro\Plumeria\Classes\ActiveScopeTrait;
use Model;

/**
 * Model
 */
class Service extends Model
{
    use ActiveScopeTrait;

    public $timestamps = false;

    public $attachOne = [
        'photo_1' => 'System\Models\File',
        'photo_2' => 'System\Models\File',
        'photo_3' => 'System\Models\File',
    ];

    public $table = 'cedro_plumeria_services';
}
