<?php

namespace Modules\Salons\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Modules\Salons\Models\Salon;

class StoreSalonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Salon::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'members' => ['array'],
            'members.*' => ['integer', 'distinct', Rule::exists('users', 'id'), $this->notInAnotherSalon()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'members.*.unique' => __('This person already works in another salon.'),
        ];
    }

    /**
     * An account can work in one salon only.
     */
    protected function notInAnotherSalon(): Unique
    {
        return Rule::unique('salon_user', 'user_id');
    }
}
