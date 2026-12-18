<?php

namespace Modules\Catalog\Contracts;

/**
 * What other modules may know about a salon's services. The Staff module
 * uses it to list the services a person can do, without touching the
 * Catalog module's classes.
 */
interface ServiceDirectory
{
    /**
     * Active services of the salon, for checkboxes and select boxes.
     *
     * @return list<array{id: int, name: string, category: string|null}>
     */
    public function optionsForSalon(int $salonId): array;

    /**
     * Names of the given services, keyed by id.
     *
     * @param  list<int>  $ids
     * @return array<int, string>
     */
    public function namesFor(array $ids): array;

    /**
     * Whether every given service belongs to the salon.
     *
     * @param  list<int>  $ids
     */
    public function allBelongToSalon(array $ids, int $salonId): bool;
}
