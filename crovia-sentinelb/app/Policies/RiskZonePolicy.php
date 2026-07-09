<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RiskZone;
use Illuminate\Auth\Access\HandlesAuthorization;

class RiskZonePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RiskZone');
    }

    public function view(AuthUser $authUser, RiskZone $riskZone): bool
    {
        return $authUser->can('View:RiskZone');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RiskZone');
    }

    public function update(AuthUser $authUser, RiskZone $riskZone): bool
    {
        return $authUser->can('Update:RiskZone');
    }

    public function delete(AuthUser $authUser, RiskZone $riskZone): bool
    {
        return $authUser->can('Delete:RiskZone');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RiskZone');
    }

    public function restore(AuthUser $authUser, RiskZone $riskZone): bool
    {
        return $authUser->can('Restore:RiskZone');
    }

    public function forceDelete(AuthUser $authUser, RiskZone $riskZone): bool
    {
        return $authUser->can('ForceDelete:RiskZone');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RiskZone');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RiskZone');
    }

    public function replicate(AuthUser $authUser, RiskZone $riskZone): bool
    {
        return $authUser->can('Replicate:RiskZone');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RiskZone');
    }

}