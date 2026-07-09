<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Prediction;
use Illuminate\Auth\Access\HandlesAuthorization;

class PredictionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Prediction');
    }

    public function view(AuthUser $authUser, Prediction $prediction): bool
    {
        return $authUser->can('View:Prediction');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Prediction');
    }

    public function update(AuthUser $authUser, Prediction $prediction): bool
    {
        return $authUser->can('Update:Prediction');
    }

    public function delete(AuthUser $authUser, Prediction $prediction): bool
    {
        return $authUser->can('Delete:Prediction');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Prediction');
    }

    public function restore(AuthUser $authUser, Prediction $prediction): bool
    {
        return $authUser->can('Restore:Prediction');
    }

    public function forceDelete(AuthUser $authUser, Prediction $prediction): bool
    {
        return $authUser->can('ForceDelete:Prediction');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Prediction');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Prediction');
    }

    public function replicate(AuthUser $authUser, Prediction $prediction): bool
    {
        return $authUser->can('Replicate:Prediction');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Prediction');
    }

}