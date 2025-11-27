<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\ApiController;
use App\Services\RoleService;
use App\Http\Resources\Roles\RoleCollection;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Role\StoreRoleRequest;
use App\Http\Requests\Role\UpdateRoleRequest;
use App\Http\Resources\Roles\RoleResource;
use Exception;
use App\Models\Role;

class RoleController extends ApiController
{
    protected array $requestFields = [
        'name',
        'type',
        'permissions',
    ];

    public function __construct(protected RoleService $service) {}

    public function index($type = null): RoleCollection|JsonResponse
    {
        try {

            $roles = $this->service->getAllRoles($type);
            return new RoleCollection($roles);
        } catch (\Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function store(StoreRoleRequest $request): RoleResource|JsonResponse
    {
        try {
            $role = $this->service->store($request->only($this->requestFields));

            return new RoleResource($role);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function update(UpdateRoleRequest $request, Role $role): RoleResource|JsonResponse
    {
        try {
            $role = $this->service->update($role, $request->only($this->requestFields));

            return new RoleResource($role);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function show(Role $role): RoleResource|JsonResponse
    {
        try {
            return new RoleResource($role);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function delete(Role $role): RoleResource|JsonResponse
    {
        try {
            $this->service->destroy($role);

            return $this->respondSuccess();
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }
}
