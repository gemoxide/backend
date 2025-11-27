<?php

namespace App\Http\Requests\Permission;

use App\Http\Requests\ApiFormRequest;
use App\Models\User;

class SortPermissionRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return auth()->user() && auth()->user()->hasRole(User::USER_TYPE_ADMIN);
    }

    public function rules(): array
    {
        return [
            'ids.*' => ['required', 'exists:permissions,id']
        ];
    }
}
