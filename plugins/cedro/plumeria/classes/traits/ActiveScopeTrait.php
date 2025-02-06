<?php

namespace Cedro\Plumeria\Classes\Traits;

trait ActiveScopeTrait
{
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
