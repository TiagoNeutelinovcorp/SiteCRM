<?php

namespace App\Policies;

use App\Models\CalendarEvent;
use App\Models\User;
use App\Policies\Concerns\ChecksTenant;

class CalendarEventPolicy
{
    use ChecksTenant;

    public function viewAny(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function view(User $user, CalendarEvent $event): bool
    {
        return $this->sameTenant($user, $event);
    }

    public function create(User $user): bool
    {
        return (bool) $user->tenant_id;
    }

    public function update(User $user, CalendarEvent $event): bool
    {
        return $this->sameTenant($user, $event);
    }

    public function delete(User $user, CalendarEvent $event): bool
    {
        return $this->sameTenant($user, $event);
    }
}
