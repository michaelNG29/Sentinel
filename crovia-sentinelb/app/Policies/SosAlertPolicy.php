<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SosAlert;
use Illuminate\Auth\Access\HandlesAuthorization;

class SosAlertPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SosAlert');
    }

    public function view(AuthUser $authUser, SosAlert $sosAlert): bool
    {
        return $authUser->can('View:SosAlert');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SosAlert');
    }

    public function update(AuthUser $authUser, SosAlert $sosAlert): bool
    {
        return $authUser->can('Update:SosAlert');
    }

    public function delete(AuthUser $authUser, SosAlert $sosAlert): bool
    {
        return $authUser->can('Delete:SosAlert');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:SosAlert');
    }

    public function restore(AuthUser $authUser, SosAlert $sosAlert): bool
    {
        return $authUser->can('Restore:SosAlert');
    }

    public function forceDelete(AuthUser $authUser, SosAlert $sosAlert): bool
    {
        return $authUser->can('ForceDelete:SosAlert');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SosAlert');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SosAlert');
    }

    public function replicate(AuthUser $authUser, SosAlert $sosAlert): bool
    {
        return $authUser->can('Replicate:SosAlert');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SosAlert');
    }

}