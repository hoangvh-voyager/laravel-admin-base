<?php

namespace Modules\Salons\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Modules\Salons\Contracts\CurrentSalon;
use Modules\Salons\Models\Branch;

class StoreBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Branch::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', $this->uniqueName()],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Branch names only have to be unique within one salon.
     */
    protected function uniqueName(): Unique
    {
        return Rule::unique('branches', 'name')->where('salon_id', $this->salonId());
    }

    protected function salonId(): int
    {
        return app(CurrentSalon::class)->id() ?? 0;
    }
}
