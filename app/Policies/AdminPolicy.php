<?php

namespace App\Policies;

use App\Models\User;

class AdminPolicy
{
    public function write(User $user): bool
    {
        return $user->role === 'admin';
    }
}
