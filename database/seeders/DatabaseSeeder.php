<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Pobla la base de datos con dos tenants de demostración, inventario y pedidos iniciales.
     */
    public function run(): void
    {
        $tenantA = Tenant::query()->firstOrCreate(
            ['slug' => 'distribuidora-pacifico'],
            [
                'name' => 'Distribuidora Pacífico S.A.',
                'tax_id' => '0991234567001',
                'email' => 'ventas@pacifico.local',
                'is_active' => true,
            ]
        );

        $userA = User::query()->firstOrCreate(
            ['email' => 'admin@pacifico.local'],
            [
                'tenant_id' => $tenantA->id,
                'name' => 'Luis Anchundia',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
            ]
        );

        $productsA = [
            ['sku' => 'PAC-001', 'name' => 'Teclado Mecánico USB-C', 'unit_price' => '65.00', 'stock' => 25],
            ['sku' => 'PAC-002', 'name' => 'Mouse Ergonómico Inalámbrico', 'unit_price' => '32.50', 'stock' => 40],
            ['sku' => 'PAC-003', 'name' => 'Monitor LED 24 Pulgadas', 'unit_price' => '189.90', 'stock' => 10],
            ['sku' => 'PAC-004', 'name' => 'Silla Ergonómica Malla Negra', 'unit_price' => '185.00', 'stock' => 14],
        ];

        $savedProductsA = [];
        foreach ($productsA as $item) {
            $savedProductsA[$item['sku']] = Product::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenantA->id, 'sku' => $item['sku']],
                array_merge($item, [
                    'tenant_id' => $tenantA->id,
                    'description' => 'Producto de catálogo inicial - Pacífico',
                    'is_active' => true,
                ])
            );
        }

        if (Order::query()->withoutGlobalScopes()->where('tenant_id', $tenantA->id)->doesntExist()) {
            $this->seedOrder($tenantA, $userA, 'ORD-T1-1042', 'Supermercados La Favorita S.A.', 'compras@favorita.local', OrderStatus::PENDIENTE, [
                [$savedProductsA['PAC-001'], 4],
                [$savedProductsA['PAC-002'], 6],
            ]);
            $this->seedOrder($tenantA, $userA, 'ORD-T1-1041', 'Clínica Kennedy Central', 'adquisiciones@kennedy.local', OrderStatus::PAGADO, [
                [$savedProductsA['PAC-003'], 3],
            ], 'PAY-20261205-KENN01');
            $this->seedOrder($tenantA, $userA, 'ORD-T1-1040', 'Grupo Industrial Solís', 'pagos@solis.local', OrderStatus::PROCESANDO, [
                [$savedProductsA['PAC-004'], 4],
            ], 'PAY-20261205-SOLI02');
            $this->seedOrder($tenantA, $userA, 'ORD-T1-1039', 'Constructora Horizonte Cía. Ltda.', 'compras@horizonte.local', OrderStatus::ENVIADO, [
                [$savedProductsA['PAC-001'], 5],
                [$savedProductsA['PAC-003'], 2],
            ], 'PAY-20261204-HORI03');
        }

        $tenantB = Tenant::query()->firstOrCreate(
            ['slug' => 'comercial-andes'],
            [
                'name' => 'Comercial Los Andes Cía. Ltda.',
                'tax_id' => '1799876543001',
                'email' => 'pedidos@andes.local',
                'is_active' => true,
            ]
        );

        $userB = User::query()->firstOrCreate(
            ['email' => 'admin@andes.local'],
            [
                'tenant_id' => $tenantB->id,
                'name' => 'Administrador Andes',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
            ]
        );

        $productsB = [
            ['sku' => 'AND-001', 'name' => 'Café Arábigo Premium 500g', 'unit_price' => '14.50', 'stock' => 60],
            ['sku' => 'AND-002', 'name' => 'Prensa Francesa Acero 1L', 'unit_price' => '38.00', 'stock' => 18],
            ['sku' => 'AND-003', 'name' => 'Aceite de Oliva Extra Virgen 1L', 'unit_price' => '24.00', 'stock' => 30],
        ];

        $savedProductsB = [];
        foreach ($productsB as $item) {
            $savedProductsB[$item['sku']] = Product::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenantB->id, 'sku' => $item['sku']],
                array_merge($item, [
                    'tenant_id' => $tenantB->id,
                    'description' => 'Producto de catálogo inicial - Los Andes',
                    'is_active' => true,
                ])
            );
        }

        if (Order::query()->withoutGlobalScopes()->where('tenant_id', $tenantB->id)->doesntExist()) {
            $this->seedOrder($tenantB, $userB, 'ORD-T2-2019', 'Hoteles Cordillera Real', 'compras@cordillera.local', OrderStatus::PENDIENTE, [
                [$savedProductsB['AND-001'], 10],
                [$savedProductsB['AND-002'], 4],
            ]);
            $this->seedOrder($tenantB, $userB, 'ORD-T2-2018', 'Restaurante La Marisquería', 'pedidos@marisqueria.local', OrderStatus::ENVIADO, [
                [$savedProductsB['AND-003'], 8],
            ], 'PAY-20261205-MARI01');
        }
    }

    /**
     * @param  list<array{0: Product, 1: int}>  $lines
     */
    private function seedOrder(
        Tenant $tenant,
        User $user,
        string $orderNumber,
        string $customerName,
        string $customerEmail,
        OrderStatus $status,
        array $lines,
        ?string $paymentRef = null,
    ): void {
        $subtotal = 0.0;
        foreach ($lines as [$product, $qty]) {
            $subtotal = round($subtotal + ((float) $product->unit_price * $qty), 2);
        }
        $tax = round($subtotal * 0.15, 2);
        $total = round($subtotal + $tax, 2);

        $order = Order::query()->withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'order_number' => $orderNumber,
            'customer_name' => $customerName,
            'customer_email' => $customerEmail,
            'status' => $status,
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'tax' => number_format($tax, 2, '.', ''),
            'total' => number_format($total, 2, '.', ''),
            'payment_reference' => $paymentRef,
            'paid_at' => $paymentRef !== null ? now()->subHours(2) : null,
        ]);

        foreach ($lines as [$product, $qty]) {
            $lineSub = round((float) $product->unit_price * $qty, 2);
            OrderItem::query()->withoutGlobalScopes()->create([
                'tenant_id' => $tenant->id,
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->unit_price,
                'quantity' => $qty,
                'subtotal' => number_format($lineSub, 2, '.', ''),
            ]);
        }

        OrderStatusHistory::query()->withoutGlobalScopes()->create([
            'tenant_id' => $tenant->id,
            'order_id' => $order->id,
            'changed_by' => $user->id,
            'from_status' => null,
            'to_status' => $status,
            'comment' => 'Pedido inicial de demostración.',
        ]);
    }
}
