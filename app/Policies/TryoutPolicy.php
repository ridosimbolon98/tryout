<?php

namespace App\Policies;

use App\Models\Tryout;
use App\Models\User;

class TryoutPolicy
{
    public function view(User $user, Tryout $tryout): bool
    {
        return $user->id === $tryout->user_id;
    }

    public function update(User $user, Tryout $tryout): bool
    {
        return $user->id === $tryout->user_id && $tryout->status === 'in_progress';
    }
}
