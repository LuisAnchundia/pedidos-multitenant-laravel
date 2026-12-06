<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Tenancy\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app(TenantContext::class)->clear();
        parent::tearDown();
    }

    public function test_protected_routes_require_authentication(): void
    {
        $this->getJson('/api/pedidos')->assertUnauthorized();
        $this->getJson('/api/productos')->assertUnauthorized();
    }

    public function test_register_creates_tenant_user_and_bearer_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'tenant_name' => 'Tienda Costa S.A.',
            'tax_id' => '0991112223001',
            'name' => 'Luis Anchundia',
            'email' => 'luis@costa.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.email', 'luis@costa.test')
            ->assertJsonPath('user.tenant.name', 'Tienda Costa S.A.');

        $this->assertDatabaseHas('tenants', ['name' => 'Tienda Costa S.A.']);
        $this->assertDatabaseHas('users', ['email' => 'luis@costa.test']);
    }

    public function test_inactive_tenant_is_blocked_with_403(): void
    {
        $tenant = Tenant::factory()->create(['is_active' => false]);
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        Sanctum::actingAs($user);

        $this->getJson('/api/pedidos')->assertForbidden();
    }

    public function test_tenant_cannot_read_or_modify_another_tenants_products_or_orders(): void
    {
        Queue::fake();

        $tenantA = Tenant::factory()->create(['name' => 'Tenant A']);
        $userA = User::factory()->create(['tenant_id' => $tenantA->id]);
        $productA = Product::factory()->create([
            'tenant_id' => $tenantA->id,
            'sku' => 'ONLY-A-01',
            'unit_price' => '50.00',
            'stock' => 10,
        ]);

        $tenantB = Tenant::factory()->create(['name' => 'Tenant B']);
        $userB = User::factory()->create(['tenant_id' => $tenantB->id]);

        Sanctum::actingAs($userA);

        $orderResponse = $this->postJson('/api/pedidos', [
            'customer_name' => 'Cliente A',
            'customer_email' => 'cliente.a@test.com',
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 2],
            ],
        ])->assertCreated();

        $orderIdA = $orderResponse->json('data.id');

        // Cambia al Tenant B y verifica aislamiento total.
        app(TenantContext::class)->clear();
        Sanctum::actingAs($userB);

        $this->getJson('/api/productos')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->getJson('/api/pedidos')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->getJson("/api/pedidos/{$orderIdA}")
            ->assertNotFound();

        $this->putJson("/api/pedidos/{$orderIdA}/estado", [
            'status' => 'pagado',
        ])->assertNotFound();

        $this->postJson('/api/pedidos', [
            'customer_name' => 'Intento Cruzado',
            'customer_email' => 'cruzado@test.com',
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 1],
            ],
        ])->assertUnprocessable()
            ->assertJsonPath('error_code', 'PRODUCT_UNAVAILABLE');
    }
}
