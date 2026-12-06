<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterTenantRequest;
use App\Http\Resources\UserResource;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function register(RegisterTenantRequest $request): JsonResponse
    {
        $validated = $request->validated();

        [$tenant, $user] = DB::transaction(function () use ($validated): array {
            $baseSlug = $validated['tenant_slug'] ?? Str::slug($validated['tenant_name']);
            $slug = $baseSlug !== '' ? $baseSlug : 'tenant-'.Str::lower(Str::random(6));

            if (Tenant::query()->where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(4));
            }

            $tenant = Tenant::query()->create([
                'name' => $validated['tenant_name'],
                'slug' => $slug,
                'tax_id' => $validated['tax_id'] ?? null,
                'email' => $validated['email'],
                'is_active' => true,
            ]);

            $user = User::query()->create([
                'tenant_id' => $tenant->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'admin',
            ]);

            return [$tenant, $user];
        });

        $token = $user->createToken('api-token')->plainTextToken;
        $user->setRelation('tenant', $tenant);

        return response()->json([
            'message' => 'Tenant y usuario registrados correctamente.',
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => new UserResource($user),
        ], Response::HTTP_CREATED);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()
            ->with('tenant')
            ->where('email', $validated['email'])
            ->first();

        if ($user === null || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        if ($user->tenant === null || ! $user->tenant->is_active) {
            return response()->json([
                'message' => 'El tenant asociado a esta cuenta se encuentra inactivo.',
            ], Response::HTTP_FORBIDDEN);
        }

        $tokenName = $validated['device_name'] ?? 'api-token';
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'message' => 'Autenticación exitosa.',
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => new UserResource($user),
        ], Response::HTTP_OK);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Sesión cerrada y token revocado.',
        ], Response::HTTP_OK);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('tenant');

        return response()->json([
            'user' => new UserResource($user),
        ], Response::HTTP_OK);
    }
}
