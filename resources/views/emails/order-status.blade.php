Hola {{ $order->customer_name }},

Tu pedido {{ $order->order_number }} en {{ $order->tenant?->name ?? 'la tienda' }} ahora se encuentra en estado: {{ $order->status->label() }}.

Resumen del pedido:
- Subtotal: ${{ number_format((float) $order->subtotal, 2) }}
- IVA (15%): ${{ number_format((float) $order->tax, 2) }}
- Total: ${{ number_format((float) $order->total, 2) }}
@if ($order->payment_reference)
- Referencia de pago: {{ $order->payment_reference }}
@endif

Gracias por tu compra.
