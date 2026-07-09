<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RiskZoneHistory;
use Illuminate\Auth\Access\HandlesAuthorization;

class RiskZoneHistoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RiskZoneHistory');
    }

    public function view(AuthUser $authUser, RiskZoneHistory $riskZoneHistory): bool
    {
        return $authUser->can('View:RiskZoneHistory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RiskZoneHistory');
    }

    public function update(AuthUser $authUser, RiskZoneHistory $riskZoneHistory): bool
    {
        return $authUser->can('Update:RiskZoneHistory');
    }

    public function delete(AuthUser $authUser, RiskZoneHistory $riskZoneHistory): bool
    {
        return $authUser->can('Delete:RiskZoneHistory');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RiskZoneHistory');
    }

    public function restore(AuthUser $authUser, RiskZoneHistory $riskZoneHistory): bool
    {
        return $authUser->can('Restore:RiskZoneHistory');
    }

    public function forceDelete(AuthUser $authUser, RiskZoneHistory $riskZoneHistory): bool
    {
        return $authUser->can('ForceDelete:RiskZoneHistory');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RiskZoneHistory');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RiskZoneHistory');
    }

    public function replicate(AuthUser $authUser, RiskZoneHistory $riskZoneHistory): bool
    {
        return $authUser->can('Replicate:RiskZoneHistory');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RiskZoneHistory');
    }

}