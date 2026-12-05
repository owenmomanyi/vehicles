<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\GateTransaction;
use Illuminate\Auth\Access\HandlesAuthorization;

class GateTransactionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GateTransaction');
    }

    public function view(AuthUser $authUser, GateTransaction $gateTransaction): bool
    {
        return $authUser->can('View:GateTransaction');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GateTransaction');
    }

    public function update(AuthUser $authUser, GateTransaction $gateTransaction): bool
    {
        return $authUser->can('Update:GateTransaction');
    }

    public function delete(AuthUser $authUser, GateTransaction $gateTransaction): bool
    {
        return $authUser->can('Delete:GateTransaction');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:GateTransaction');
    }

    public function restore(AuthUser $authUser, GateTransaction $gateTransaction): bool
    {
        return $authUser->can('Restore:GateTransaction');
    }

    public function forceDelete(AuthUser $authUser, GateTransaction $gateTransaction): bool
    {
        return $authUser->can('ForceDelete:GateTransaction');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:GateTransaction');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:GateTransaction');
    }

    public function replicate(AuthUser $authUser, GateTransaction $gateTransaction): bool
    {
        return $authUser->can('Replicate:GateTransaction');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:GateTransaction');
    }

}