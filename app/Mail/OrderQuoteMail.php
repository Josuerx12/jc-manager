<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderQuoteMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Order $order,
        private readonly string $pdfContent,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('services.jcdev.email', 'contato@jcdev.com.br'), 'JCDEV'),
            subject: 'Orçamento JCDEV #' . substr($this->order->id, 0, 8),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-quote',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn (): string => $this->pdfContent,
                'orcamento-jcdev-' . substr($this->order->id, 0, 8) . '.pdf',
            )->withMime('application/pdf'),
        ];
    }
}
