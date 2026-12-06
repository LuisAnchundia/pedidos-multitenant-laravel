<?php

namespace App\Services;

use App\Contracts\InvoicePdfGeneratorInterface;
use App\Models\Order;

class SimplePdfInvoiceGenerator implements InvoicePdfGeneratorInterface
{
    /**
     * Genera un documento PDF 1.4 estándar con el comprobante del pedido.
     */
    public function generate(Order $order): string
    {
        $order->loadMissing(['tenant', 'items']);

        $lines = [
            'COMPROBANTE DE PEDIDO',
            str_repeat('=', 66),
            sprintf('Empresa (Tenant): %s', $order->tenant?->name ?? 'N/A'),
            sprintf('RUC / ID Fiscal : %s', $order->tenant?->tax_id ?? 'N/A'),
            sprintf('Numero de Pedido: %s', $order->order_number),
            sprintf('Estado          : %s', $order->status->label()),
            sprintf('Fecha de Emision: %s', now()->format('Y-m-d H:i:s')),
            sprintf('Ref. de Pago    : %s', $order->payment_reference ?? 'Pendiente'),
            str_repeat('-', 66),
            sprintf('Cliente         : %s', $order->customer_name),
            sprintf('Correo          : %s', $order->customer_email),
            str_repeat('-', 66),
            sprintf('%-30s %6s %12s %12s', 'Producto', 'Cant.', 'P. Unit.', 'Subtotal'),
            str_repeat('-', 66),
        ];

        foreach ($order->items as $item) {
            $name = $this->truncate($item->product_name, 30);
            $lines[] = sprintf(
                '%-30s %6d %12s %12s',
                $name,
                $item->quantity,
                number_format((float) $item->unit_price, 2),
                number_format((float) $item->subtotal, 2),
            );
        }

        $lines[] = str_repeat('-', 66);
        $lines[] = sprintf('%50s %12s', 'Subtotal USD:', number_format((float) $order->subtotal, 2));
        $lines[] = sprintf('%50s %12s', 'IVA (15%) USD:', number_format((float) $order->tax, 2));
        $lines[] = sprintf('%50s %12s', 'TOTAL USD:', number_format((float) $order->total, 2));
        $lines[] = str_repeat('=', 66);
        $lines[] = 'Documento generado asincronamente por el motor de colas Laravel.';

        return $this->buildPdfDocument($lines);
    }

    /**
     * @param  list<string>  $lines
     */
    private function buildPdfDocument(array $lines): string
    {
        $contentParts = [
            'BT',
            '/F1 10 Tf',
            '40 790 Td',
            '14 TL',
        ];

        foreach ($lines as $index => $line) {
            $escaped = $this->escapePdfText($line);
            $contentParts[] = $index === 0 ? "({$escaped}) Tj" : "T* ({$escaped}) Tj";
        }

        $contentParts[] = 'ET';
        $stream = implode("\n", $contentParts);

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>',
            5 => sprintf("<< /Length %d >>\nstream\n%s\nendstream", strlen($stream), $stream),
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= sprintf("xref\n0 %d\n", count($objects) + 1);
        $pdf .= "0000000000 65535 f \n";

        foreach (array_keys($objects) as $id) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $pdf .= sprintf(
            "trailer\n<< /Size %d /Root 1 0 R >>\nstartxref\n%d\n%%%%EOF\n",
            count($objects) + 1,
            $xrefOffset,
        );

        return $pdf;
    }

    private function escapePdfText(string $text): string
    {
        $latin1 = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        $clean = $latin1 !== false ? $latin1 : $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }

    private function truncate(string $text, int $maxLength): string
    {
        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        return mb_substr($text, 0, $maxLength - 3).'...';
    }
}
