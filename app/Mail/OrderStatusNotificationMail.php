<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Order $order,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: sprintf(
                'Pedido %s - Estado: %s',
                $this->order->order_number,
                $this->order->status->label(),
            ),
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.order-status',
            with: [
                'order' => $this->order,
            ],
        );
    }
}
