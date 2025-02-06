<?php

namespace Cedro\Plumeria\Models;

use Model;
use RainLab\Translate\Behaviors\TranslatableModel;

/**
 * Model
 */
class CardinalNumerals extends Model
{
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
    public $table = 'cedro_plumeria_cardinal_numerals';

    public array $translatable = ['name', 'one', 'many', 'special', 'extra1'];
}
