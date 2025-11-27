<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\RegisterUserRequest;
use App\Http\Resources\User\UserResource;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Services\UserService;
use App\Events\UserLogin;
use App\Events\UserRegistered;

class AuthController extends Controller
{
    public function __construct(protected UserService $service) {}

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 401);
            }

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();

                $token = $user->createToken('API Token')->accessToken;
                // $token = $user->createToken('API Token')->plainTextToken;

                return response()->json([
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                    'expires_in' => 3600,
                    'user' => new UserResource($user),
                ]);
            }

            return response()->json(['error' => 'Invalid credentials'], 401);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function refresh(Request $request) {
        $request->validate(['refresh_token' => 'required']);

        $response = Http::asForm()->post(url('/oauth/token'), [
            'grant_type' => 'refresh_token',
            'refresh_token' => $request->refresh_token,
            'client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
            'client_secret' => env('PASSPORT_PASSWORD_CLIENT_SECRET'),
        ]);

        return $response->json();
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        // $request = $request->user()->token();
        // $request->revoke();
        // $user = $request->user();

        // $user->token()->revoke();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function user(Request $request)
    {
        try {
            return new UserResource($request->user());
        } catch (\Exception $e) {
            return $this->respondWithError($e->getMessage());
        }
    }

    public function users()
    {
        try {
            // return new UserResource($request->user());
            $users = $this->service->getAllUsers();
            return response()->json($users);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function register(RegisterUserRequest $request)
    {
        try {
            $user = User::create($request->validated());
            $user->assignRole(Role::ROLE_USER);

            event(new UserRegistered($user));

            return response()->json(['message' => 'User registered successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
