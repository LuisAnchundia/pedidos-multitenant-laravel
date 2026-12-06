<?php

namespace Tests\Feature;

use App\Jobs\GenerateOrderInvoicePdfJob;
use App\Jobs\SendOrderNotificationJob;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use App\Tenancy\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app(TenantContext::class)->clear();
        parent::tearDown();
    }

    public function test_order_creation_deducts_stock_calculates_totals_and_is_idempotent(): void
    {
        Queue::fake();

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'unit_price' => '100.00',
            'stock' => 10,
        ]);

        Sanctum::actingAs($user);

        $payload = [
            'customer_name' => 'Carlos Mendoza',
            'customer_email' => 'carlos@cliente.test',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ];

        $first = $this->withHeader('Idempotency-Key', 'order-key-001')
            ->postJson('/api/pedidos', $payload);

        $first->assertCreated()
            ->assertJsonPath('data.status', 'pendiente')
            ->assertJsonPath('data.subtotal', '200.00')
            ->assertJsonPath('data.tax', '30.00')
            ->assertJsonPath('data.total', '230.00');

        $this->assertSame(8, $product->fresh()->stock);
        Queue::assertPushed(SendOrderNotificationJob::class, 1);

        // Reintento con la misma Idempotency-Key no duplica pedido ni descuenta stock nuevamente.
        $replay = $this->withHeader('Idempotency-Key', 'order-key-001')
            ->postJson('/api/pedidos', $payload);

        $replay->assertOk()
            ->assertHeader('X-Idempotent-Replay', 'true')
            ->assertJsonPath('data.id', $first->json('data.id'));

        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_insufficient_stock_rolls_back_transaction_atomically(): void
    {
        Queue::fake();

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $productA = Product::factory()->create(['tenant_id' => $tenant->id, 'stock' => 5]);
        $productB = Product::factory()->create(['tenant_id' => $tenant->id, 'stock' => 1]);

        Sanctum::actingAs($user);

        $this->postJson('/api/pedidos', [
            'customer_name' => 'Ana Ruiz',
            'customer_email' => 'ana@cliente.test',
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 2],
                ['product_id' => $productB->id, 'quantity' => 4],
            ],
        ])->assertUnprocessable()
            ->assertJsonPath('error_code', 'INSUFFICIENT_STOCK');

        // Ningún producto debe haberse descontado y ningún pedido debe persistir.
        $this->assertSame(5, $productA->fresh()->stock);
        $this->assertSame(1, $productB->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
        Queue::assertNothingPushed();
    }

    public function test_full_state_machine_flow_queues_jobs_and_generates_pdf_invoice(): void
    {
        Queue::fake();
        Storage::fake('local');

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'unit_price' => '40.00',
            'stock' => 10,
        ]);

        Sanctum::actingAs($user);

        $orderId = $this->postJson('/api/pedidos', [
            'customer_name' => 'María Paredes',
            'customer_email' => 'maria@cliente.test',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ])->assertCreated()->json('data.id');

        // No puede saltar directamente de pendiente a enviado.
        $this->putJson("/api/pedidos/{$orderId}/estado", ['status' => 'enviado'])
            ->assertUnprocessable()
            ->assertJsonPath('error_code', 'INVALID_STATUS_TRANSITION');

        // Factura no disponible en estado pendiente.
        $this->getJson("/api/pedidos/{$orderId}/factura")
            ->assertUnprocessable();

        // Pendiente -> Pagado (encola notificación + factura PDF).
        $this->putJson("/api/pedidos/{$orderId}/estado", ['status' => 'pagado'])
            ->assertOk()
            ->assertJsonPath('data.status', 'pagado');

        Queue::assertPushed(GenerateOrderInvoicePdfJob::class, 1);

        // Descarga factura PDF válida.
        $pdfResponse = $this->get("/api/pedidos/{$orderId}/factura");
        $pdfResponse->assertOk();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-1.4', $pdfResponse->getContent());

        // Pagado -> Procesando -> Enviado.
        $this->putJson("/api/pedidos/{$orderId}/estado", ['status' => 'procesando'])
            ->assertOk()
            ->assertJsonPath('data.status', 'procesando');

        $this->putJson("/api/pedidos/{$orderId}/estado", ['status' => 'enviado'])
            ->assertOk()
            ->assertJsonPath('data.status', 'enviado');
    }

    public function test_cancelling_order_restores_inventory_atomically(): void
    {
        Queue::fake();

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $product = Product::factory()->create([
            'tenant_id' => $tenant->id,
            'stock' => 12,
        ]);

        Sanctum::actingAs($user);

        $orderId = $this->postJson('/api/pedidos', [
            'customer_name' => 'Pedro Vera',
            'customer_email' => 'pedro@cliente.test',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5],
            ],
        ])->assertCreated()->json('data.id');

        $this->assertSame(7, $product->fresh()->stock);

        $this->putJson("/api/pedidos/{$orderId}/estado", [
            'status' => 'cancelado',
            'comment' => 'Solicitud de cancelación del cliente.',
        ])->assertOk()
            ->assertJsonPath('data.status', 'cancelado');

        $this->assertSame(12, $product->fresh()->stock);
    }
}
