<?php

namespace App\Policies;

use App\Models\Creature;
use App\Models\User;

class CreaturePolicy
{
    public function update(User $user, Creature $creature): bool
    {
        if ($user->isMaster()) {
            return true;
        }

        return $creature->owner_user_id === $user->id;
    }

    public function delete(User $user, Creature $creature): bool
    {
        return $user->isMaster();
    }
}
