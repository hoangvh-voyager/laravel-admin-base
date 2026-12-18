<?php

namespace Modules\Salons\Services;

use Modules\Salons\Exceptions\SalonActionNotAllowed;
use Modules\Salons\Models\Branch;
use Modules\Salons\Repositories\Contracts\BranchRepository;

/**
 * The rules for a salon's branches.
 */
class BranchService
{
    public function __construct(private readonly BranchRepository $branches) {}

    /**
     * @param  array{name: string, phone?: string|null, address?: string|null}  $data
     */
    public function create(int $salonId, array $data, bool $active): Branch
    {
        return $this->branches->create([
            'salon_id' => $salonId,
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'is_active' => $active,
        ]);
    }

    /**
     * @param  array{name: string, phone?: string|null, address?: string|null}  $data
     */
    public function update(Branch $branch, array $data, bool $active): Branch
    {
        return $this->branches->update($branch, [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'is_active' => $active,
        ]);
    }

    /**
     * @throws SalonActionNotAllowed
     */
    public function delete(Branch $branch): void
    {
        if ($this->branches->countForSalon($branch->salon_id) <= 1) {
            throw SalonActionNotAllowed::deleteLastBranch();
        }

        $this->branches->delete($branch);
    }
}
