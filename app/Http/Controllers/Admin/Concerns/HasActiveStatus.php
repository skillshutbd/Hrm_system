<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Employee model-e `use HasActiveStatus;` koro.
 *
 * Employee::active()      -> shudhu status = active
 * Employee::notInactive() -> active + pending (directory / approval flow-er jonno)
 * Employee::inactive()    -> shudhu inactive
 */
trait HasActiveStatus
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), 'active');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), 'inactive');
    }

    public function scopeNotInactive(Builder $query): Builder
    {
        $col = $this->qualifyColumn('status');

        return $query->where(fn (Builder $q) => $q->whereNull($col)->orWhere($col, '!=', 'inactive'));
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }
}