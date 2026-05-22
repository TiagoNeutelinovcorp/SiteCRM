<?php

namespace App\Policies;

use App\Models\AutomationRule;
use App\Models\User;
use App\Policies\Concerns\ChecksTenant;

class AutomationRulePolicy
{
    use ChecksTenant;

    public function update(User $user, AutomationRule $rule): bool
    {
        return $this->sameTenant($user, $rule);
    }

    public function delete(User $user, AutomationRule $rule): bool
    {
        return $this->sameTenant($user, $rule);
    }
}
