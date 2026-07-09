<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MedicalEmergency;
use Illuminate\Auth\Access\HandlesAuthorization;

class MedicalEmergencyPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MedicalEmergency');
    }

    public function view(AuthUser $authUser, MedicalEmergency $medicalEmergency): bool
    {
        return $authUser->can('View:MedicalEmergency');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MedicalEmergency');
    }

    public function update(AuthUser $authUser, MedicalEmergency $medicalEmergency): bool
    {
        return $authUser->can('Update:MedicalEmergency');
    }

    public function delete(AuthUser $authUser, MedicalEmergency $medicalEmergency): bool
    {
        return $authUser->can('Delete:MedicalEmergency');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:MedicalEmergency');
    }

    public function restore(AuthUser $authUser, MedicalEmergency $medicalEmergency): bool
    {
        return $authUser->can('Restore:MedicalEmergency');
    }

    public function forceDelete(AuthUser $authUser, MedicalEmergency $medicalEmergency): bool
    {
        return $authUser->can('ForceDelete:MedicalEmergency');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MedicalEmergency');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MedicalEmergency');
    }

    public function replicate(AuthUser $authUser, MedicalEmergency $medicalEmergency): bool
    {
        return $authUser->can('Replicate:MedicalEmergency');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MedicalEmergency');
    }

}