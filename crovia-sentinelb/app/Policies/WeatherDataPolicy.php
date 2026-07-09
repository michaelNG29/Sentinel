<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\WeatherData;
use Illuminate\Auth\Access\HandlesAuthorization;

class WeatherDataPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:WeatherData');
    }

    public function view(AuthUser $authUser, WeatherData $weatherData): bool
    {
        return $authUser->can('View:WeatherData');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:WeatherData');
    }

    public function update(AuthUser $authUser, WeatherData $weatherData): bool
    {
        return $authUser->can('Update:WeatherData');
    }

    public function delete(AuthUser $authUser, WeatherData $weatherData): bool
    {
        return $authUser->can('Delete:WeatherData');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:WeatherData');
    }

    public function restore(AuthUser $authUser, WeatherData $weatherData): bool
    {
        return $authUser->can('Restore:WeatherData');
    }

    public function forceDelete(AuthUser $authUser, WeatherData $weatherData): bool
    {
        return $authUser->can('ForceDelete:WeatherData');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:WeatherData');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:WeatherData');
    }

    public function replicate(AuthUser $authUser, WeatherData $weatherData): bool
    {
        return $authUser->can('Replicate:WeatherData');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:WeatherData');
    }

}