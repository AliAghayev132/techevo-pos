<?php

namespace App\Policies;

use App\Models\MehsuluAdinaQebulEden;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MehsuluAdinaQebulEdenPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, MehsuluAdinaQebulEden $mehsuluAdinaQebulEden): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MehsuluAdinaQebulEden $mehsuluAdinaQebulEden): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MehsuluAdinaQebulEden $mehsuluAdinaQebulEden): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MehsuluAdinaQebulEden $mehsuluAdinaQebulEden): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MehsuluAdinaQebulEden $mehsuluAdinaQebulEden): bool
    {
        //
    }
}
