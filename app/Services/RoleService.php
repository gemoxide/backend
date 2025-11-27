<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Services\BaseService;
use App\Exceptions\GeneralException;

class RoleService extends BaseService
{
    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function getAllRoles(): Collection|LengthAwarePaginator
    {
        $perPage = request()->get('per_page', 10);
        $page = request()->get('page', 1);
        $orderBy = request()->get('order_by', 'id');
        $search = request()->get('search');
        $type = request()->get('type');

        $roles = Role::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%');
        })
            ->when($type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->orderBy($orderBy, 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return $roles;
    }

    /**
     * @param  array  $data
     * @return Role
     *
     * @throws GeneralException
     * @throws \Throwable
     */
    public function store(array $data = []): Role
    {
        DB::beginTransaction();

        try {
            /** @var Role $role */
            $role = $this->model::create(['type' => $data['type'], 'name' => $data['name']]);
            $role->syncPermissions($data['permissions'] ?? []);
        } catch (Exception $e) {
            DB::rollBack();

            throw new GeneralException($e->getMessage());
        }


        DB::commit();

        return $role;
    }

    /**
     * @param  Role  $role
     * @param  array  $data
     * @return Role
     *
     * @throws GeneralException
     * @throws \Throwable
     */
    public function update(Role $role, array $data = []): Role
    {
        DB::beginTransaction();

        try {
            $role->update(['type' => $data['type'], 'name' => $data['name']]);
            $role->syncPermissions($data['permissions'] ?? []);
        } catch (Exception $e) {
            DB::rollBack();

            throw new GeneralException(__('There was a problem updating the role.'));
        }

        DB::commit();

        return $role;
    }

    /**
     * @param  Role  $role
     * @return bool
     *
     * @throws GeneralException
     */
    public function destroy(Role $role): bool
    {
        if ($role->users()->count()) {
            throw new GeneralException(__('You can not delete a role with associated users.'));
        }

        if ($this->deleteById($role->id)) {
            return true;
        }

        throw new GeneralException(__('There was a problem deleting the role.'));
    }
}
