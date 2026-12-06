<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\Order;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Valida y procesa el pago del pedido, devolviendo la referencia de transacción.
     */
    public function process(Order $order, ?string $externalReference = null): string
    {
        if ((float) $order->total <= 0) {
            throw new DomainException(
                message: 'El monto del pedido debe ser mayor a cero para procesar el pago.',
                errorCode: 'INVALID_PAYMENT_AMOUNT',
            );
        }

        if ($externalReference !== null && trim($externalReference) !== '') {
            return trim($externalReference);
        }

        return sprintf(
            'PAY-%s-%s',
            now()->format('Ymd'),
            Str::upper(Str::random(8)),
        );
    }
}
