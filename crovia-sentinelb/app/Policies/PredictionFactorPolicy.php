<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PredictionFactor;
use Illuminate\Auth\Access\HandlesAuthorization;

class PredictionFactorPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PredictionFactor');
    }

    public function view(AuthUser $authUser, PredictionFactor $predictionFactor): bool
    {
        return $authUser->can('View:PredictionFactor');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PredictionFactor');
    }

    public function update(AuthUser $authUser, PredictionFactor $predictionFactor): bool
    {
        return $authUser->can('Update:PredictionFactor');
    }

    public function delete(AuthUser $authUser, PredictionFactor $predictionFactor): bool
    {
        return $authUser->can('Delete:PredictionFactor');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PredictionFactor');
    }

    public function restore(AuthUser $authUser, PredictionFactor $predictionFactor): bool
    {
        return $authUser->can('Restore:PredictionFactor');
    }

    public function forceDelete(AuthUser $authUser, PredictionFactor $predictionFactor): bool
    {
        return $authUser->can('ForceDelete:PredictionFactor');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PredictionFactor');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PredictionFactor');
    }

    public function replicate(AuthUser $authUser, PredictionFactor $predictionFactor): bool
    {
        return $authUser->can('Replicate:PredictionFactor');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PredictionFactor');
    }

}