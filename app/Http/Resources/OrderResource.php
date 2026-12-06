<?php

namespace App\Http\Resources;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Order */
class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'order_number' => $this->order_number,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'allowed_transitions' => array_map(
                static fn (OrderStatus $status) => $status->value,
                $this->status->allowedTransitions(),
            ),
            'subtotal' => (string) $this->subtotal,
            'tax' => (string) $this->tax,
            'total' => (string) $this->total,
            'payment_reference' => $this->payment_reference,
            'paid_at' => $this->paid_at?->toIso8601String(),
            'has_invoice' => $this->invoice_path !== null,
            'notes' => $this->notes,
            'created_by' => new UserResource($this->whenLoaded('user')),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'status_history' => $this->whenLoaded('statusHistories', fn () => $this->statusHistories->map(
                static fn (OrderStatusHistory $entry) => [
                    'from_status' => $entry->from_status?->value,
                    'to_status' => $entry->to_status->value,
                    'comment' => $entry->comment,
                    'changed_by' => $entry->changed_by,
                    'created_at' => $entry->created_at?->toIso8601String(),
                ]
            )),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
