<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\IncidentCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncidentCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:IncidentCategory');
    }

    public function view(AuthUser $authUser, IncidentCategory $incidentCategory): bool
    {
        return $authUser->can('View:IncidentCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:IncidentCategory');
    }

    public function update(AuthUser $authUser, IncidentCategory $incidentCategory): bool
    {
        return $authUser->can('Update:IncidentCategory');
    }

    public function delete(AuthUser $authUser, IncidentCategory $incidentCategory): bool
    {
        return $authUser->can('Delete:IncidentCategory');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:IncidentCategory');
    }

    public function restore(AuthUser $authUser, IncidentCategory $incidentCategory): bool
    {
        return $authUser->can('Restore:IncidentCategory');
    }

    public function forceDelete(AuthUser $authUser, IncidentCategory $incidentCategory): bool
    {
        return $authUser->can('ForceDelete:IncidentCategory');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:IncidentCategory');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:IncidentCategory');
    }

    public function replicate(AuthUser $authUser, IncidentCategory $incidentCategory): bool
    {
        return $authUser->can('Replicate:IncidentCategory');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:IncidentCategory');
    }

}