<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Permission;
use App\Services\PermissionService;
use App\Http\Controllers\ApiController;
use App\Http\Resources\Permissions\PermissionCollection;
use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Permission\SortPermissionRequest;

class PermissionController extends ApiController
{
    public function __construct(protected PermissionService $service) {}


    public function index(string $type = null): PermissionCollection|JsonResponse
    {
        try {
            $query = Permission::query();

            if ($type) {
                $query->where('type', $type);
            }

            $permissions = $query->orderBy('name', 'asc')->get();

            return new PermissionCollection($permissions);
        } catch (\Throwable $e) {
            return $this->respondWithError($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        }
    }

    public function sortPermissions(SortPermissionRequest $request, string $type): PermissionCollection|JsonResponse
    {
        try {
            $data = $request->validated()['ids'];
            $this->service->sort($data);

            return $this->index($type);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }
}
