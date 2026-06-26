<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    /**
     * Determine whether the user can view any services (own list).
     */
    public function viewAny(User $user): bool
    {
        return $this->isServiceProvider($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Service $service): bool
    {
        return $this->isServiceProvider($user) && $service->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->isServiceProvider($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Service $service): bool
    {
        return $this->isServiceProvider($user) && $service->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Service $service): bool
    {
        return $this->isServiceProvider($user) && $service->user_id === $user->id;
    }

    protected function isServiceProvider(User $user): bool
    {
        return $user->user_type === 'service_provider' && $user->vendor_type === 'vendor_5';
    }
}
