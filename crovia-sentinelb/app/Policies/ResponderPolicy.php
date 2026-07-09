<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Responder;
use Illuminate\Auth\Access\HandlesAuthorization;

class ResponderPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Responder');
    }

    public function view(AuthUser $authUser, Responder $responder): bool
    {
        return $authUser->can('View:Responder');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Responder');
    }

    public function update(AuthUser $authUser, Responder $responder): bool
    {
        return $authUser->can('Update:Responder');
    }

    public function delete(AuthUser $authUser, Responder $responder): bool
    {
        return $authUser->can('Delete:Responder');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Responder');
    }

    public function restore(AuthUser $authUser, Responder $responder): bool
    {
        return $authUser->can('Restore:Responder');
    }

    public function forceDelete(AuthUser $authUser, Responder $responder): bool
    {
        return $authUser->can('ForceDelete:Responder');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Responder');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Responder');
    }

    public function replicate(AuthUser $authUser, Responder $responder): bool
    {
        return $authUser->can('Replicate:Responder');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Responder');
    }

}