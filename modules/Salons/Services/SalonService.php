<?php

namespace Modules\Salons\Services;

use Illuminate\Support\Facades\DB;
use Modules\Salons\Exceptions\SalonActionNotAllowed;
use Modules\Salons\Models\Salon;
use Modules\Salons\Repositories\Contracts\BranchRepository;
use Modules\Salons\Repositories\Contracts\SalonRepository;

/**
 * The rules for opening, changing and closing salons.
 */
class SalonService
{
    public function __construct(
        private readonly SalonRepository $salons,
        private readonly BranchRepository $branches,
        private readonly SessionCurrentSalon $current,
    ) {}

    /**
     * A new salon gets its first branch straight away, so the shop can add
     * services and staff without another step.
     *
     * @param  array{name: string, phone?: string|null, address?: string|null}  $data
     * @param  list<int>  $memberIds
     */
    public function create(array $data, bool $active, array $memberIds): Salon
    {
        return DB::transaction(function () use ($data, $active, $memberIds) {
            $salon = $this->salons->create([
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'is_active' => $active,
            ]);

            $this->branches->create([
                'salon_id' => $salon->id,
                'name' => __('Main branch'),
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'is_active' => true,
            ]);

            $this->salons->syncMembers($salon, $memberIds);

            return $salon;
        });
    }

    /**
     * @param  array{name: string, phone?: string|null, address?: string|null}  $data
     * @param  list<int>  $memberIds
     */
    public function update(Salon $salon, array $data, bool $active, array $memberIds): Salon
    {
        return DB::transaction(function () use ($salon, $data, $active, $memberIds) {
            $this->salons->update($salon, [
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'is_active' => $active,
            ]);

            $this->salons->syncMembers($salon, $memberIds);

            return $salon;
        });
    }

    /**
     * Deleting a salon removes its branches, services and staff with it.
     */
    public function delete(Salon $salon): void
    {
        $this->salons->delete($salon);
    }

    /**
     * @throws SalonActionNotAllowed
     */
    public function select(Salon $salon): void
    {
        if (! $salon->is_active) {
            throw SalonActionNotAllowed::selectInactive();
        }

        $this->current->select($salon);
    }
}
