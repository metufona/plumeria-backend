<?php

namespace Cedro\Plumeria\Models;

use Cedro\Plumeria\Classes\Traits\ActiveScopeTrait;
use Model;
use RainLab\Translate\Behaviors\TranslatableModel;

/**
 * Model
 */
class Service extends Model
{
    use ActiveScopeTrait;

    public $implement = [
        TranslatableModel::class
    ];

    public array $translatable = [
        'active',
        'title',
        'description',
        'stat_num',
        'stat_text',
        'link',
        'button_label',
        'object1_name',
        'object2_name',
        'object3_name',
        'object1_price',
        'object2_price',
        'object3_price',
        'order',
    ];

    public $timestamps = false;

    public $attachOne = [
        'photo_1' => 'System\Models\File',
        'photo_2' => 'System\Models\File',
        'photo_3' => 'System\Models\File',
    ];

    public $table = 'cedro_plumeria_services';
}
