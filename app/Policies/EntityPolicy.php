<?php

namespace App\Policies;

use App\Models\Entity;
use App\Models\User;
use App\Policies\Concerns\ChecksTenant;

class EntityPolicy
{
    use ChecksTenant;

    public function viewAny(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function view(User $user, Entity $entity): bool
    {
        return $this->sameTenant($user, $entity);
    }

    public function create(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function update(User $user, Entity $entity): bool
    {
        return $this->sameTenant($user, $entity);
    }

    public function delete(User $user, Entity $entity): bool
    {
        return $this->sameTenant($user, $entity);
    }
}
