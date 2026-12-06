<?php

namespace App\Http\Controllers\Api;

use App\Contracts\InvoicePdfGeneratorInterface;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    /**
     * GET /api/pedidos - Lista los pedidos aislados del tenant autenticado.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Order::query()
            ->with(['items', 'user'])
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', (string) $request->string('status'));
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return OrderResource::collection($query->paginate($perPage));
    }

    /**
     * POST /api/pedidos - Crea una transacción de pedido con validación de inventario e idempotencia.
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $idempotencyKey = $request->header('Idempotency-Key');

        $result = $this->orderService->createOrder(
            user: $request->user(),
            payload: $request->validated(),
            idempotencyKey: is_string($idempotencyKey) ? $idempotencyKey : null,
        );

        $response = (new OrderResource($result['order']))
            ->response()
            ->setStatusCode($result['created'] ? Response::HTTP_CREATED : Response::HTTP_OK);

        if (! $result['created']) {
            $response->header('X-Idempotent-Replay', 'true');
        }

        return $response;
    }

    /**
     * GET /api/pedidos/{id} - Obtiene el detalle completo de un pedido del tenant actual.
     */
    public function show(int $id): OrderResource
    {
        $order = Order::query()
            ->with(['items', 'user', 'statusHistories'])
            ->findOrFail($id);

        return new OrderResource($order);
    }

    /**
     * PUT /api/pedidos/{id}/estado - Avanza la máquina de estados o ejecuta cancelación con rollback.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, int $id): OrderResource
    {
        $order = Order::query()->findOrFail($id);
        $validated = $request->validated();

        $updated = $this->orderService->transitionStatus(
            order: $order,
            nextStatus: OrderStatus::from($validated['status']),
            actor: $request->user(),
            comment: $validated['comment'] ?? null,
            paymentReference: $validated['payment_reference'] ?? null,
        );

        return new OrderResource($updated);
    }

    /**
     * GET /api/pedidos/{id}/factura - Descarga el comprobante PDF del pedido pagado.
     */
    public function invoice(int $id, InvoicePdfGeneratorInterface $pdfGenerator): Response
    {
        $order = Order::query()
            ->with(['tenant', 'items'])
            ->findOrFail($id);

        if ($order->status === OrderStatus::PENDIENTE || $order->status === OrderStatus::CANCELADO) {
            return response()->json([
                'message' => 'La factura PDF solo está disponible para pedidos pagados o en proceso de entrega.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $disk = Storage::disk('local');

        if ($order->invoice_path !== null && $disk->exists($order->invoice_path)) {
            $binary = $disk->get($order->invoice_path);
        } else {
            $binary = $pdfGenerator->generate($order);
            $path = sprintf('invoices/tenant_%d/%s.pdf', $order->tenant_id, $order->order_number);
            $disk->put($path, $binary);
            $order->forceFill(['invoice_path' => $path])->save();
        }

        return response($binary, Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => sprintf('inline; filename="%s.pdf"', $order->order_number),
        ]);
    }
}
