<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\IncidentMedia;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncidentMediaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:IncidentMedia');
    }

    public function view(AuthUser $authUser, IncidentMedia $incidentMedia): bool
    {
        return $authUser->can('View:IncidentMedia');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:IncidentMedia');
    }

    public function update(AuthUser $authUser, IncidentMedia $incidentMedia): bool
    {
        return $authUser->can('Update:IncidentMedia');
    }

    public function delete(AuthUser $authUser, IncidentMedia $incidentMedia): bool
    {
        return $authUser->can('Delete:IncidentMedia');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:IncidentMedia');
    }

    public function restore(AuthUser $authUser, IncidentMedia $incidentMedia): bool
    {
        return $authUser->can('Restore:IncidentMedia');
    }

    public function forceDelete(AuthUser $authUser, IncidentMedia $incidentMedia): bool
    {
        return $authUser->can('ForceDelete:IncidentMedia');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:IncidentMedia');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:IncidentMedia');
    }

    public function replicate(AuthUser $authUser, IncidentMedia $incidentMedia): bool
    {
        return $authUser->can('Replicate:IncidentMedia');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:IncidentMedia');
    }

}