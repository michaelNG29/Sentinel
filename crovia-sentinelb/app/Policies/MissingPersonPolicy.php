<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MissingPerson;
use Illuminate\Auth\Access\HandlesAuthorization;

class MissingPersonPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MissingPerson');
    }

    public function view(AuthUser $authUser, MissingPerson $missingPerson): bool
    {
        return $authUser->can('View:MissingPerson');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MissingPerson');
    }

    public function update(AuthUser $authUser, MissingPerson $missingPerson): bool
    {
        return $authUser->can('Update:MissingPerson');
    }

    public function delete(AuthUser $authUser, MissingPerson $missingPerson): bool
    {
        return $authUser->can('Delete:MissingPerson');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:MissingPerson');
    }

    public function restore(AuthUser $authUser, MissingPerson $missingPerson): bool
    {
        return $authUser->can('Restore:MissingPerson');
    }

    public function forceDelete(AuthUser $authUser, MissingPerson $missingPerson): bool
    {
        return $authUser->can('ForceDelete:MissingPerson');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MissingPerson');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MissingPerson');
    }

    public function replicate(AuthUser $authUser, MissingPerson $missingPerson): bool
    {
        return $authUser->can('Replicate:MissingPerson');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MissingPerson');
    }

}