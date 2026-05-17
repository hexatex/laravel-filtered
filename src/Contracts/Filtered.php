<?php

namespace Hexatex\LaravelFiltered\Contracts;

use Hexatex\LaravelMisc\Contracts\Model;
use Illuminate\Contracts\Database\Query\Builder;

/**
 * Methods
 * @method static Builder|Filtered|Model filter(array $filters)
 */
interface Filtered
{
    public function scopeFilter(Builder $query, array $filters): void;
}
