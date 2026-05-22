<?php

namespace App\Policies;

use App\Models\Person;
use App\Models\User;
use App\Policies\Concerns\ChecksTenant;

class PersonPolicy
{
    use ChecksTenant;

    public function viewAny(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function view(User $user, Person $person): bool
    {
        return $this->sameTenant($user, $person);
    }

    public function create(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function update(User $user, Person $person): bool
    {
        return $this->sameTenant($user, $person);
    }

    public function delete(User $user, Person $person): bool
    {
        return $this->sameTenant($user, $person);
    }
}
