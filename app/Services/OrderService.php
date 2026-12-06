<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\DomainException;
use App\Jobs\GenerateOrderInvoicePdfJob;
use App\Jobs\SendOrderNotificationJob;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use App\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    private const TAX_RATE = 0.15;

    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly PaymentService $paymentService,
    ) {}

    /**
     * Crea un pedido dentro de una transacción ACID con bloqueo pesimista de inventario.
     *
     * @param  array{
     *     customer_name: string,
     *     customer_email: string,
     *     notes?: ?string,
     *     items: list<array{product_id: int, quantity: int}>
     * }  $payload
     * @return array{order: Order, created: bool}
     */
    public function createOrder(User $user, array $payload, ?string $idempotencyKey = null): array
    {
        $tenantId = $this->tenantContext->id() ?? $user->tenant_id;

        if ($idempotencyKey !== null && trim($idempotencyKey) !== '') {
            $existing = Order::query()
                ->with(['items', 'user', 'statusHistories'])
                ->where('idempotency_key', trim($idempotencyKey))
                ->first();

            if ($existing !== null) {
                return ['order' => $existing, 'created' => false];
            }
        }

        // Agrupa cantidades repetidas por product_id y ordena los IDs para evitar deadlocks.
        $requestedQuantities = [];
        foreach ($payload['items'] as $line) {
            $productId = (int) $line['product_id'];
            $requestedQuantities[$productId] = ($requestedQuantities[$productId] ?? 0) + (int) $line['quantity'];
        }
        ksort($requestedQuantities);

        $order = DB::transaction(function () use ($user, $tenantId, $payload, $requestedQuantities, $idempotencyKey): Order {
            $productIds = array_keys($requestedQuantities);

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $preparedItems = [];
            $subtotal = 0.0;

            foreach ($requestedQuantities as $productId => $quantity) {
                /** @var Product|null $product */
                $product = $products->get($productId);

                if ($product === null || ! $product->is_active) {
                    throw new DomainException(
                        message: "El producto con ID {$productId} no existe o no está disponible para este tenant.",
                        errorCode: 'PRODUCT_UNAVAILABLE',
                        details: ['product_id' => $productId],
                    );
                }

                if ($product->stock < $quantity) {
                    throw new DomainException(
                        message: "Inventario insuficiente para '{$product->name}'. Disponible: {$product->stock}, solicitado: {$quantity}.",
                        errorCode: 'INSUFFICIENT_STOCK',
                        details: [
                            'product_id' => $product->id,
                            'available_stock' => $product->stock,
                            'requested_quantity' => $quantity,
                        ],
                    );
                }

                $unitPrice = round((float) $product->unit_price, 2);
                $lineSubtotal = round($unitPrice * $quantity, 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $tax = round($subtotal * self::TAX_RATE, 2);
            $total = round($subtotal + $tax, 2);

            $order = Order::query()->create([
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber($tenantId),
                'customer_name' => $payload['customer_name'],
                'customer_email' => $payload['customer_email'],
                'status' => OrderStatus::PENDIENTE,
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'tax' => number_format($tax, 2, '.', ''),
                'total' => number_format($total, 2, '.', ''),
                'idempotency_key' => $idempotencyKey !== null && trim($idempotencyKey) !== ''
                    ? trim($idempotencyKey)
                    : null,
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                /** @var Product $product */
                $product = $itemData['product'];

                OrderItem::query()->create([
                    'tenant_id' => $tenantId,
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => number_format($itemData['unit_price'], 2, '.', ''),
                    'quantity' => $itemData['quantity'],
                    'subtotal' => number_format($itemData['subtotal'], 2, '.', ''),
                ]);

                $product->decrement('stock', $itemData['quantity']);
            }

            OrderStatusHistory::query()->create([
                'tenant_id' => $tenantId,
                'order_id' => $order->id,
                'changed_by' => $user->id,
                'from_status' => null,
                'to_status' => OrderStatus::PENDIENTE,
                'comment' => 'Pedido creado y stock reservado.',
            ]);

            DB::afterCommit(function () use ($order, $tenantId): void {
                SendOrderNotificationJob::dispatch($order->id, $tenantId, OrderStatus::PENDIENTE->value);
            });

            return $order->load(['items', 'user', 'statusHistories']);
        });

        return ['order' => $order, 'created' => true];
    }

    /**
     * Avanza o cancela el pedido respetando la máquina de estados y haciendo rollback de stock al cancelar.
     */
    public function transitionStatus(
        Order $order,
        OrderStatus $nextStatus,
        User $actor,
        ?string $comment = null,
        ?string $paymentReference = null,
    ): Order {
        $tenantId = $this->tenantContext->id() ?? $actor->tenant_id;

        return DB::transaction(function () use ($order, $nextStatus, $actor, $tenantId, $comment, $paymentReference): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $lockedOrder->status;

            if (! $currentStatus->canTransitionTo($nextStatus)) {
                $allowed = array_map(
                    static fn (OrderStatus $status) => $status->value,
                    $currentStatus->allowedTransitions(),
                );

                throw new DomainException(
                    message: "Transición inválida: un pedido en estado '{$currentStatus->value}' no puede pasar a '{$nextStatus->value}'.",
                    errorCode: 'INVALID_STATUS_TRANSITION',
                    details: [
                        'current_status' => $currentStatus->value,
                        'requested_status' => $nextStatus->value,
                        'allowed_transitions' => $allowed,
                    ],
                );
            }

            $updates = ['status' => $nextStatus];

            if ($nextStatus === OrderStatus::PAGADO) {
                $updates['payment_reference'] = $this->paymentService->process($lockedOrder, $paymentReference);
                $updates['paid_at'] = now();
            }

            if ($nextStatus === OrderStatus::CANCELADO) {
                $this->restoreInventory($lockedOrder);
            }

            $lockedOrder->update($updates);

            OrderStatusHistory::query()->create([
                'tenant_id' => $tenantId,
                'order_id' => $lockedOrder->id,
                'changed_by' => $actor->id,
                'from_status' => $currentStatus,
                'to_status' => $nextStatus,
                'comment' => $comment ?? $this->defaultTransitionComment($nextStatus),
            ]);

            DB::afterCommit(function () use ($lockedOrder, $tenantId, $nextStatus): void {
                SendOrderNotificationJob::dispatch($lockedOrder->id, $tenantId, $nextStatus->value);

                if ($nextStatus === OrderStatus::PAGADO) {
                    GenerateOrderInvoicePdfJob::dispatch($lockedOrder->id, $tenantId);
                }
            });

            return $lockedOrder->fresh(['items', 'user', 'statusHistories']);
        });
    }

    private function restoreInventory(Order $order): void
    {
        $itemsByProduct = $order->items
            ->sortBy('product_id')
            ->values();

        if ($itemsByProduct->isEmpty()) {
            return;
        }

        $productIds = $itemsByProduct->pluck('product_id')->unique()->all();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($itemsByProduct as $item) {
            /** @var Product|null $product */
            $product = $products->get($item->product_id);

            if ($product !== null) {
                $product->increment('stock', $item->quantity);
            }
        }
    }

    private function generateOrderNumber(int $tenantId): string
    {
        return sprintf(
            'ORD-T%d-%s-%s',
            $tenantId,
            now()->format('Ymd'),
            Str::upper(Str::random(6)),
        );
    }

    private function defaultTransitionComment(OrderStatus $status): string
    {
        return match ($status) {
            OrderStatus::PENDIENTE => 'Pedido registrado.',
            OrderStatus::PAGADO => 'Pago validado correctamente.',
            OrderStatus::PROCESANDO => 'Pedido en preparación de inventario físico.',
            OrderStatus::ENVIADO => 'Pedido entregado al operador logístico.',
            OrderStatus::CANCELADO => 'Pedido cancelado con devolución controlada de inventario.',
        };
    }
}
