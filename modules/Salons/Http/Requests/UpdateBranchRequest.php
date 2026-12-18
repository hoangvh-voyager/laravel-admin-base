<?php

namespace Modules\Salons\Http\Requests;

use Illuminate\Validation\Rules\Unique;
use Modules\Salons\Models\Branch;

class UpdateBranchRequest extends StoreBranchRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->branch());
    }

    protected function uniqueName(): Unique
    {
        return parent::uniqueName()->ignore($this->branch()->id);
    }

    protected function salonId(): int
    {
        return $this->branch()->salon_id;
    }

    private function branch(): Branch
    {
        /** @var Branch $branch */
        $branch = $this->route('branch');

        return $branch;
    }
}
