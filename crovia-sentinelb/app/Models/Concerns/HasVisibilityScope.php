<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

trait HasVisibilityScope
{
    public function scopeVisibleTo(Builder $query, ?User $user)
    {
        if (! $user) {
            return $query;
        }

        if ($user->hasRole('super_admin')) {

            return $query;
        }

        if ($user->hasRole('national_admin')) {

            return $query;
        }

        if ($user->hasRole('regional_admin')) {

            return $this->whereColumnExists($query, 'region_id', $user->region_id);
        }

        if ($user->hasRole('city_admin')) {

            return $this->whereColumnExists($query, 'city_id', $user->city_id);
        }

        if ($user->hasRole('district_admin')) {

            return $this->whereColumnExists($query, 'district_id', $user->district_id);
        }

        if ($user->hasRole('agency_manager')) {

            return $this->whereColumnExists($query, 'agency_id', $user->agency_id);
        }

        if ($user->hasRole('dispatcher')) {

            return $this->whereColumnExists($query, 'agency_id', $user->agency_id);
        }

        return $query;
    }

    protected function whereColumnExists(Builder $query, string $column, mixed $value): Builder
    {
        if ($value === null) {
            return $query;
        }

        if (! Schema::hasColumn($query->getModel()->getTable(), $column)) {
            return $query;
        }

        return $query->where($column, $value);
    }
}
