<?php

namespace App\Jobs;

use App\Mail\OrderStatusNotificationMail;
use App\Models\Order;
use App\Tenancy\TenantContext;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendOrderNotificationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $orderId,
        public readonly int $tenantId,
        public readonly string $status,
    ) {}

    public function handle(TenantContext $tenantContext): void
    {
        $tenantContext->setId($this->tenantId);

        try {
            $order = Order::query()
                ->with(['tenant', 'items'])
                ->find($this->orderId);

            if ($order === null) {
                return;
            }

            Mail::to($order->customer_email)
                ->send(new OrderStatusNotificationMail($order));
        } finally {
            $tenantContext->clear();
        }
    }
}
