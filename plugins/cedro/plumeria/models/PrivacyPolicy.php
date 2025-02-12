<?php

namespace Cedro\Plumeria\Models;

use Cedro\Plumeria\Classes\Traits\ActiveScopeTrait;
use Model;
use RainLab\Translate\Behaviors\TranslatableModel;

/**
 * Model
 */
class PrivacyPolicy extends Model
{
    use ActiveScopeTrait;

    public $implement = [
        TranslatableModel::class
    ];

    /**
     * @var bool timestamps are disabled.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'cedro_plumeria_privacy_policy';

    public array $translatable = ['active', 'order', 'title', 'text'];
}
