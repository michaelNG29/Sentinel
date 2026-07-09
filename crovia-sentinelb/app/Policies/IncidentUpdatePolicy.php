<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\IncidentUpdate;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncidentUpdatePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:IncidentUpdate');
    }

    public function view(AuthUser $authUser, IncidentUpdate $incidentUpdate): bool
    {
        return $authUser->can('View:IncidentUpdate');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:IncidentUpdate');
    }

    public function update(AuthUser $authUser, IncidentUpdate $incidentUpdate): bool
    {
        return $authUser->can('Update:IncidentUpdate');
    }

    public function delete(AuthUser $authUser, IncidentUpdate $incidentUpdate): bool
    {
        return $authUser->can('Delete:IncidentUpdate');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:IncidentUpdate');
    }

    public function restore(AuthUser $authUser, IncidentUpdate $incidentUpdate): bool
    {
        return $authUser->can('Restore:IncidentUpdate');
    }

    public function forceDelete(AuthUser $authUser, IncidentUpdate $incidentUpdate): bool
    {
        return $authUser->can('ForceDelete:IncidentUpdate');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:IncidentUpdate');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:IncidentUpdate');
    }

    public function replicate(AuthUser $authUser, IncidentUpdate $incidentUpdate): bool
    {
        return $authUser->can('Replicate:IncidentUpdate');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:IncidentUpdate');
    }

}