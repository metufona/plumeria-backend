<?php

namespace Cedro\Plumeria\Models;

use Cedro\Plumeria\Classes\Traits\ActiveScopeTrait;
use Model;
use October\Rain\Database\Traits\SoftDelete;
use RainLab\Translate\Behaviors\TranslatableModel;

/**
 * Model
 */
class QuestionAnswer extends Model
{
    use ActiveScopeTrait;
    use SoftDelete;

    public $implement = [
        TranslatableModel::class
    ];

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];
    /**
     * @var bool timestamps are disabled.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'cedro_plumeria_faq';

    public array $translatable = ['active', 'answer', 'order', 'question'];
}
