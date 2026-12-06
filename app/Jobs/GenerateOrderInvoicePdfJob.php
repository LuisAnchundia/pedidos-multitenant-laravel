<?php

namespace App\Jobs;

use App\Contracts\InvoicePdfGeneratorInterface;
use App\Models\Order;
use App\Tenancy\TenantContext;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateOrderInvoicePdfJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $orderId,
        public readonly int $tenantId,
    ) {}

    public function handle(
        TenantContext $tenantContext,
        InvoicePdfGeneratorInterface $pdfGenerator,
    ): void {
        $tenantContext->setId($this->tenantId);

        try {
            $order = Order::query()
                ->with(['tenant', 'items'])
                ->find($this->orderId);

            if ($order === null) {
                return;
            }

            $pdfBinary = $pdfGenerator->generate($order);
            $path = sprintf('invoices/tenant_%d/%s.pdf', $this->tenantId, $order->order_number);

            Storage::disk('local')->put($path, $pdfBinary);

            $order->forceFill([
                'invoice_path' => $path,
            ])->save();
        } finally {
            $tenantContext->clear();
        }
    }
}
