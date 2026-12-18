<?php

namespace Modules\Catalog\Services;

use Modules\Catalog\Models\Service;
use Modules\Catalog\Repositories\Contracts\ServiceRepository;

/**
 * Adds, changes and removes the services a salon sells.
 */
class CatalogService
{
    public function __construct(private readonly ServiceRepository $services) {}

    /**
     * @param  array{name: string, category?: string|null, duration_minutes: int|string, price: int|string, description?: string|null}  $data
     */
    public function create(int $salonId, array $data, bool $active): Service
    {
        return $this->services->create([
            'salon_id' => $salonId,
            ...$this->attributes($data),
            'is_active' => $active,
        ]);
    }

    /**
     * @param  array{name: string, category?: string|null, duration_minutes: int|string, price: int|string, description?: string|null}  $data
     */
    public function update(Service $service, array $data, bool $active): Service
    {
        return $this->services->update($service, [
            ...$this->attributes($data),
            'is_active' => $active,
        ]);
    }

    /**
     * Removing a service also takes it off the staff who could do it.
     */
    public function delete(Service $service): void
    {
        $this->services->delete($service);
    }

    /**
     * @param  array{name: string, category?: string|null, duration_minutes: int|string, price: int|string, description?: string|null}  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        $category = trim((string) ($data['category'] ?? ''));

        return [
            'name' => $data['name'],
            'category' => $category === '' ? null : $category,
            'duration_minutes' => (int) $data['duration_minutes'],
            'price' => (int) $data['price'],
            'description' => $data['description'] ?? null,
        ];
    }
}
