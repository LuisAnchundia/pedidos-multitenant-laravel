<?php

namespace App\Http\Middleware;

use App\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantContext
{
    public function __construct(
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * Inyecta el Tenant_ID del usuario autenticado en el contexto global del ORM.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return response()->json([
                'message' => 'No autenticado. Debe enviar un token Bearer válido.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $tenant = $user->tenant;

        if ($tenant === null || ! $tenant->is_active) {
            return response()->json([
                'message' => 'El tenant asociado al usuario no existe o se encuentra inactivo.',
            ], Response::HTTP_FORBIDDEN);
        }

        $this->tenantContext->set($tenant);

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $this->tenantContext->clear();
    }
}
