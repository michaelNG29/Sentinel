<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\IncidentType;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncidentTypePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:IncidentType');
    }

    public function view(AuthUser $authUser, IncidentType $incidentType): bool
    {
        return $authUser->can('View:IncidentType');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:IncidentType');
    }

    public function update(AuthUser $authUser, IncidentType $incidentType): bool
    {
        return $authUser->can('Update:IncidentType');
    }

    public function delete(AuthUser $authUser, IncidentType $incidentType): bool
    {
        return $authUser->can('Delete:IncidentType');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:IncidentType');
    }

    public function restore(AuthUser $authUser, IncidentType $incidentType): bool
    {
        return $authUser->can('Restore:IncidentType');
    }

    public function forceDelete(AuthUser $authUser, IncidentType $incidentType): bool
    {
        return $authUser->can('ForceDelete:IncidentType');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:IncidentType');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:IncidentType');
    }

    public function replicate(AuthUser $authUser, IncidentType $incidentType): bool
    {
        return $authUser->can('Replicate:IncidentType');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:IncidentType');
    }

}