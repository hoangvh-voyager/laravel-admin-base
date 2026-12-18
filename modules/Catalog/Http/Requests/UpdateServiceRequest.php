<?php

namespace Modules\Catalog\Http\Requests;

use Illuminate\Validation\Rules\Unique;
use Modules\Catalog\Models\Service;

class UpdateServiceRequest extends StoreServiceRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->service());
    }

    protected function uniqueName(): Unique
    {
        return parent::uniqueName()->ignore($this->service()->id);
    }

    protected function salonId(): int
    {
        return $this->service()->salon_id;
    }

    private function service(): Service
    {
        /** @var Service $service */
        $service = $this->route('service');

        return $service;
    }
}
