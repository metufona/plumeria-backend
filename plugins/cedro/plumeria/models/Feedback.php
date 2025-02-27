<?php

namespace Cedro\Plumeria\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Model;
use October\Rain\Database\Traits\Validation;

/**
 * Model
 */
class Feedback extends Model
{
    use Validation;

    protected $fillable = ['date_in', 'date_out', 'name', 'email', 'phone_number', 'message'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'cedro_plumeria_feedback';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    protected function dateIn(): Attribute
    {
        return $this->dateMutator();
    }

    protected function dateOut(): Attribute
    {
        return $this->dateMutator();
    }

    protected function dateMutator(): Attribute
    {
        return Attribute::make(
            get: fn(string $date) => date('d.m.Y', strtotime($date)),
            set: fn(string $date) => date('Y-m-d', strtotime($date))
        );
    }
}
