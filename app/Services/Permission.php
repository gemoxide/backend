<?php

namespace App\Services;

use App\Services\BaseService;
use App\Models\Permission;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * Class PermissionService.
 */
class PermissionService extends BaseService
{
    /**
     * PermissionService constructor.
     *
     * @param  Permission  $permission
     */
    public function __construct(Permission $permission)
    {
        $this->model = $permission;
    }

    /**
     * @return mixed
     */
    public function getCategorizedPermissions()
    {
        return $this->model::isMaster()
            ->with('children')
            ->get();
    }

    /**
     * @return mixed
     */
    public function getUncategorizedPermissions()
    {
        return $this->model::singular()
            ->orderBy('sort', 'asc')
            ->get();
    }

    public function sort(array $data = []): void
    {
        DB::beginTransaction();

        try {
            $this->model::setNewOrder($data);
        } catch (Exception $e) {
            DB::rollBack();

            throw new \Exception($e->getMessage());
        }

        DB::commit();
    }
}
