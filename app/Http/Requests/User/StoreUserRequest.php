<?php

namespace App\Http\Requests\User;

use App\Models\User;
use App\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class StoreUserRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in([User::USER_TYPE_ADMIN, User::USER_TYPE_USER])],
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed'],
            'password_confirmation' => ['required'],
            'mobile' => ['required'],
            'roles' => ['required', 'array'],
        ];
    }
}
