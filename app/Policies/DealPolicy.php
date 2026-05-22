<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;
use App\Policies\Concerns\ChecksTenant;

class DealPolicy
{
    use ChecksTenant;

    public function viewAny(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function view(User $user, Deal $deal): bool
    {
        return $this->sameTenant($user, $deal);
    }

    public function create(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function update(User $user, Deal $deal): bool
    {
        return $this->sameTenant($user, $deal);
    }

    public function delete(User $user, Deal $deal): bool
    {
        return $this->sameTenant($user, $deal);
    }
}
