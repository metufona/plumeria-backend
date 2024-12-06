<?php

namespace Cedro\Plumeria\Classes;

trait ActiveScopeTrait
{
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
