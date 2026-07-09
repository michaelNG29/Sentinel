<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Sighting;
use Illuminate\Auth\Access\HandlesAuthorization;

class SightingPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Sighting');
    }

    public function view(AuthUser $authUser, Sighting $sighting): bool
    {
        return $authUser->can('View:Sighting');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Sighting');
    }

    public function update(AuthUser $authUser, Sighting $sighting): bool
    {
        return $authUser->can('Update:Sighting');
    }

    public function delete(AuthUser $authUser, Sighting $sighting): bool
    {
        return $authUser->can('Delete:Sighting');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Sighting');
    }

    public function restore(AuthUser $authUser, Sighting $sighting): bool
    {
        return $authUser->can('Restore:Sighting');
    }

    public function forceDelete(AuthUser $authUser, Sighting $sighting): bool
    {
        return $authUser->can('ForceDelete:Sighting');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Sighting');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Sighting');
    }

    public function replicate(AuthUser $authUser, Sighting $sighting): bool
    {
        return $authUser->can('Replicate:Sighting');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Sighting');
    }

}