<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserObserver
{
    public function updated(User $user): void
    {
        $this->clearUserCache($user);
    }

    public function deleted(User $user): void
    {
        $this->clearUserCache($user);
    }

    protected function clearUserCache(User $user): void
    {
        Cache::tags(["user_meta_{$user->id}"])->flush();
    }
}
