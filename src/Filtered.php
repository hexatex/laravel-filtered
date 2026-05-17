<?php

namespace Hexatex\LaravelFiltered;

use Illuminate\Contracts\Database\Query\Builder;

trait Filtered
{
    public function scopeFilter(Builder $query, array $filters): void
    {
        // todo
    }
}
