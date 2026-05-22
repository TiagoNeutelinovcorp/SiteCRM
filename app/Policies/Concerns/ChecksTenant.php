<?php

namespace App\Policies\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait ChecksTenant
{
    protected function sameTenant(User $user, Model $model): bool
    {
        return $user->tenant_id
            && isset($model->tenant_id)
            && (int) $user->tenant_id === (int) $model->tenant_id;
    }
}
