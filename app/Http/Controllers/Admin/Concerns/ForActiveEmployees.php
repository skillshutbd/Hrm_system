<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Leave model-e `use ForActiveEmployees;` koro.
 *
 * Leave::forActiveEmployees()->...  -> inactive employee-der leave bad
 *
 * Dashboard, leave list, calendar, report -- jekhane leave dekhano hoy shob jaygay ei scope lagao.
 */
trait ForActiveEmployees
{
    public function scopeForActiveEmployees(Builder $query): Builder
    {
        return $query->whereHas('employee', fn (Builder $q) => $q->notInactive());
    }
}