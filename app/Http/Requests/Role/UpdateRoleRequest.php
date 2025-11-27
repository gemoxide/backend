<?php

namespace App\Http\Requests\Role;

use App\Models\User;
use App\Http\Requests\ApiFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UpdateRoleRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $roleId = $this->route('role')->id ?? null;

        return [
            'type' => ['required', Rule::in([User::USER_TYPE_ADMIN, User::USER_TYPE_USER])],
            'name' => ['required', 'max:100', Rule::unique('roles')->ignore($roleId)],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => [Rule::exists('permissions', 'id')->where('type', $this->type)],
        ];
    }
}
