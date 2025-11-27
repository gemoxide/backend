<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Exceptions\GeneralException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function getAllUsers(): Collection
    {
        return User::all();
    }

    /**
     * Upload user signature from base64 image data
     *
     * @param User $user
     * @param string $base64Image
     * @return array
     * @throws \Exception
     */
    public function uploadSignature(User $user, string $base64Image): array
    {
        // Check if it's a data URL format (data:image/png;base64,...)
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64Image, $matches)) {
            throw new \Exception('Invalid image format. Expected data URL format (data:image/png;base64,...)');
        }

        $imageType = $matches[1];
        $base64Data = substr($base64Image, strpos($base64Image, ',') + 1);
        $imageData = base64_decode($base64Data);

        if ($imageData === false) {
            throw new \Exception('Invalid base64 image data');
        }

        $randomFilename = Str::random(40) . '.' . $imageType;

        $user->addMediaFromBase64($base64Data)
            ->usingFileName($randomFilename)
            ->toMediaCollection('signature', 's3');

        // $folderPath = $user->id . '/signature';

        // if (!Storage::disk('public')->exists($folderPath)) {
        //     Storage::disk('public')->makeDirectory($folderPath);
        // }

        // Storage::disk('public')->put($folderPath . '/' . $randomFilename, $imageData);

        // $user->signature = $randomFilename;
        // $user->save();

        // $url = asset('storage/' . $folderPath . '/' . $randomFilename);

        return [
            'message' => 'Signature uploaded successfully',
            // 'url' => $url,
            'url' => $user->getFirstTemporaryUrl(now()->addMinutes(5), 'signature', 's3'),
            'filename' => $randomFilename,
        ];
    }

    public function uploadAvatar(User $user, array $data = []): array
    {
        $randomFilename = Str::random(40) . '.' . $data['avatar']->getClientOriginalExtension();

        $user->addMedia($data['avatar'])->toMediaCollection('avatar', 's3');

        return [
            'message' => 'Avatar uploaded successfully',
            'url' => $user->getFirstTemporaryUrl(now()->addMinutes(5), 'avatar', 's3'),
            'filename' => $randomFilename,
        ];
    }

    /**
     * @param array $data
     * @return User
     *
     * @throws GeneralException
     * @throws \Throwable
     */
    public function store(array $data = []): User
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => $data['password'],
                'mobile' => $data['mobile'],
                'role' => $data['role'],
            ]);

            // Convert role IDs to Role models for syncRoles
            if (isset($data['roles']) && is_array($data['roles']) && !empty($data['roles'])) {
                $roleIds = array_map('intval', $data['roles']);
                $roles = Role::whereIn('id', $roleIds)->get();
                $user->syncRoles($roles);
            }
        } catch (Exception $e) {
            DB::rollBack();

            throw new GeneralException($e->getMessage());
        }

        DB::commit();

        return $user;
    }

    /**
     * @param User $user
     * @param array $data
     * @return User
     *
     * @throws \Throwable
     */
    public function update(User $user, array $data = []): User
    {
        DB::beginTransaction();

        try {
            $user->update([
                'name' => $data['name'] ?? $user->name,
                'email' => isset($data['email']) ? strtolower($data['email']) : strtolower($user->email),
                'mobile' => $data['mobile'] ?? $user->mobile,
                'role' => $data['role'] ?? $user->role,
            ]);

            // Sync roles if provided
            if (isset($data['roles']) && is_array($data['roles']) && !empty($data['roles'])) {
                // Convert role IDs to Role models for syncRoles
                $roleIds = array_map('intval', $data['roles']);
                $roles = Role::whereIn('id', $roleIds)->get();
                $user->syncRoles($roles);
            }
        } catch (Exception $e) {
            DB::rollBack();

            // Log the actual error for debugging
            Log::error('User update failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'data' => $data,
                'exception' => $e
            ]);

            throw new GeneralException(__('There was a problem updating this user. Please try again.'));
        }

        DB::commit();

        return $user;
    }

    /**
     * @param User $user
     * @param $data
     * @param bool $expired
     * @return User
     *
     * @throws \Throwable
     */
    public function updatePassword(User $user, $data, $expired = false): User
    {
        if (isset($data['current_password'])) {
            throw_if(
                !Hash::check($data['current_password'], $user->password),
                new GeneralException(__('That is not your old password.'))
            );
        }

        // Reset the expiration clock
        if ($expired) {
            $user->password_changed_at = now();
        }

        $user->password = $data['password'];

        return tap($user)->update();
    }

    /**
     * @throws GeneralException
     */
    public function destroy(User $user): bool
    {
        if ($user->delete()) {

            return true;
        }

        throw new GeneralException(__('There was a problem permanently deleting this user. Please try again.'));
    }
}
