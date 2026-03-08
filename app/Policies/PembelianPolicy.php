<?php

namespace App\Policies;

use App\Models\Pembelian;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PembelianPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Pembelian $pembelian): bool
    {
        return $user->isAdmin() || $user->id === $pembelian->user_id;
    }

    public function create(User $user): bool
    {
        return false; // Creation handled via public form
    }

    public function update(User $user, Pembelian $pembelian): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Pembelian $pembelian): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Pembelian $pembelian): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Pembelian $pembelian): bool
    {
        return $user->isAdmin();
    }
}
