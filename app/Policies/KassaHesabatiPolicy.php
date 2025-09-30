<?php

namespace App\Policies;

use App\Models\KassaHesabati;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KassaHesabatiPolicy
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
    public function view(User $user, KassaHesabati $kassaHesabati): bool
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
    public function update(User $user, KassaHesabati $kassaHesabati): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, KassaHesabati $kassaHesabati): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, KassaHesabati $kassaHesabati): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, KassaHesabati $kassaHesabati): bool
    {
        //
    }
}
