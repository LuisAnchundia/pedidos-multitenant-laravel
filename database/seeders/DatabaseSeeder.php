<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Pobla la base de datos con dos tenants de demostración y su inventario inicial.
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

        User::query()->firstOrCreate(
            ['email' => 'admin@pacifico.local'],
            [
                'tenant_id' => $tenantA->id,
                'name' => 'Administrador Pacífico',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
            ]
        );

        $productsA = [
            ['sku' => 'PAC-001', 'name' => 'Teclado Mecánico USB-C', 'unit_price' => '65.00', 'stock' => 25],
            ['sku' => 'PAC-002', 'name' => 'Mouse Ergonómico Inalámbrico', 'unit_price' => '32.50', 'stock' => 40],
            ['sku' => 'PAC-003', 'name' => 'Monitor LED 24 Pulgadas', 'unit_price' => '189.90', 'stock' => 10],
        ];

        foreach ($productsA as $item) {
            Product::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenantA->id, 'sku' => $item['sku']],
                array_merge($item, [
                    'tenant_id' => $tenantA->id,
                    'description' => 'Producto de catálogo inicial - Pacífico',
                    'is_active' => true,
                ])
            );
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

        User::query()->firstOrCreate(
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
        ];

        foreach ($productsB as $item) {
            Product::query()->withoutGlobalScopes()->firstOrCreate(
                ['tenant_id' => $tenantB->id, 'sku' => $item['sku']],
                array_merge($item, [
                    'tenant_id' => $tenantB->id,
                    'description' => 'Producto de catálogo inicial - Los Andes',
                    'is_active' => true,
                ])
            );
        }
    }
}
