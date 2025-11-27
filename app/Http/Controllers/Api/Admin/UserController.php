<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Services\UserService;
use App\Http\Controllers\ApiController;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UpdateUserPasswordRequest;
use App\Http\Resources\User\UserCollection;
use App\Http\Resources\User\UserResource;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class UserController extends ApiController
{
    protected array $requestFields = [
        'name',
        'role',
        'email',
        'password',
        'mobile',
        'roles',
    ];

    public function __construct(protected UserService $service) {}

    public function index(): UserCollection|JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 25);
            $search = request()->get('search');
            $orderBy = request()->get('order_by', 'id');
            $direction = request()->get('direction', 'desc');
            $organization = request()->get('organization');

            $users = User::when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            })
                ->when($organization, fn($query) => $query->where('organization_id', $organization))
                ->orderBy($orderBy, $direction)
                ->paginate($perPage);

            return new UserCollection($users);
        } catch (Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $user = $this->service->store($request->only(array_merge($this->requestFields, ['email_verified' => true])));

            return new UserResource($user);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function update(UpdateUserRequest $request, User $user): UserResource|JsonResponse
    {
        try {
            $data = $request->only($this->requestFields);

            // Remove password from update if it's empty
            if (isset($data['password']) && empty($data['password'])) {
                unset($data['password']);
            }

            $user = $this->service->update($user, $data);

            return new UserResource($user);
        } catch (Exception $e) {
            Log::error('UserController update error: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'request_data' => $request->all(),
                'exception' => $e
            ]);

            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function updatePassword(UpdateUserPasswordRequest $request, User $user): UserResource|JsonResponse
    {
        try {
            $user = $this->service->updatePassword($user, $request->only(['current_password', 'password']));

            return new UserResource($user);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function show(User $user): UserResource|JsonResponse
    {
        try {
            return new UserResource($user);
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }

    public function delete(User $user): UserResource|JsonResponse
    {
        try {
            $this->service->destroy($user);

            return $this->respondSuccess();
        } catch (Exception $e) {
            return $this->respondWithError([$e->getMessage()]);
        }
    }
}
