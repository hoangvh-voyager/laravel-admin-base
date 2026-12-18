<?php

namespace Modules\Staff\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Catalog\Contracts\ServiceDirectory;
use Modules\Salons\Contracts\CurrentSalon;
use Modules\Staff\Models\StaffMember;

class StoreStaffMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', StaffMember::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'position' => ['required', 'string', Rule::in(StaffMember::POSITIONS)],
            'branch_id' => ['nullable', 'integer', $this->branchOfThisSalon()],
            'hired_on' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
            'services' => ['array', $this->servicesOfThisSalon()],
            'services.*' => ['integer', 'distinct'],
        ];
    }

    protected function salonId(): int
    {
        return app(CurrentSalon::class)->id() ?? 0;
    }

    private function branchOfThisSalon(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! app(CurrentSalon::class)->hasBranch((int) $value)) {
                $fail(__('Pick a branch of this salon.'));
            }
        };
    }

    private function servicesOfThisSalon(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $ids = array_values(array_map(intval(...), (array) $value));

            if (! app(ServiceDirectory::class)->allBelongToSalon($ids, $this->salonId())) {
                $fail(__('Pick services of this salon.'));
            }
        };
    }
}
