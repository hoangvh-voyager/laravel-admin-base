<?php

namespace Modules\Users\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends StoreUserRequest
{
    public function authorize(): bool
    {
        /** @var User $user */
        $user = $this->route('user');

        return $this->user()->can('update', $user);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('user');

        return [
            ...parent::rules(),
            ...$this->profileRules($user->id),
            // Leave the password empty to keep the current one.
            'password' => ['nullable', 'string', Password::default(), 'confirmed'],
        ];
    }
}
