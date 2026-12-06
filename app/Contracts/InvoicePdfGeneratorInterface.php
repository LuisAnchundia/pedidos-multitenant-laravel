<?php

namespace App\Contracts;

use App\Models\Order;

interface InvoicePdfGeneratorInterface
{
    /**
     * Genera el contenido binario de la factura en formato PDF para el pedido.
     */
    public function generate(Order $order): string;
}
