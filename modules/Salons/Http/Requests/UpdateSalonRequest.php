<?php

namespace Modules\Salons\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Modules\Salons\Models\Salon;

class UpdateSalonRequest extends StoreSalonRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->salon());
    }

    protected function notInAnotherSalon(): Unique
    {
        $salonId = $this->salon()->id;

        return Rule::unique('salon_user', 'user_id')
            ->where(fn (Builder $query) => $query->where('salon_id', '!=', $salonId));
    }

    private function salon(): Salon
    {
        /** @var Salon $salon */
        $salon = $this->route('salon');

        return $salon;
    }
}
