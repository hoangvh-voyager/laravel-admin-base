<?php

namespace Modules\Catalog\Policies;

use App\Models\User;
use Modules\Catalog\Models\Service;
use Modules\Salons\Contracts\CurrentSalon;

/**
 * Staff manage the services of their own salon only.
 */
class ServicePolicy
{
    public function __construct(private readonly CurrentSalon $salon) {}

    public function viewAny(User $actor): bool
    {
        return $actor->can('services.view');
    }

    public function create(User $actor): bool
    {
        return $actor->can('services.create');
    }

    public function update(User $actor, Service $service): bool
    {
        return $actor->can('services.update') && $service->salon_id === $this->salon->id();
    }

    public function delete(User $actor, Service $service): bool
    {
        return $actor->can('services.delete') && $service->salon_id === $this->salon->id();
    }
}
