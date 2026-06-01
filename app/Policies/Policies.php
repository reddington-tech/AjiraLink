<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Job;
use App\Models\Notification;

class JobPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Job $job): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Job $job): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user, Job $job): bool
    {
        return $user->isAdmin();
    }
}

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function suspend(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function activate(User $user, User $model): bool
    {
        return $user->isAdmin();
    }
}

class NotificationPolicy
{
    public function view(User $user, Notification $notification): bool
    {
        return $user->id === $notification->user_id;
    }

    public function markAsRead(User $user, Notification $notification): bool
    {
        return $user->id === $notification->user_id;
    }
}
