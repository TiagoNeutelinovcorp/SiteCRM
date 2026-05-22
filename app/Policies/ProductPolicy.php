<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use App\Policies\Concerns\ChecksTenant;

class ProductPolicy
{
    use ChecksTenant;

    public function view(User $user, Product $product): bool
    {
        return $this->sameTenant($user, $product);
    }
}
