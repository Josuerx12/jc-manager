<?php

namespace App\Services;

use App\Mail\OrderQuoteMail;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OrderQuoteEmailService
{
    public function send(Order $order): void
    {
        $order->load(['customer', 'coupon', 'orderProducts.product', 'orderServices.service']);

        if (blank($order->customer?->email)) {
            throw ValidationException::withMessages([
                'customer_id' => 'O cliente deste orçamento não possui e-mail cadastrado.',
            ]);
        }

        $pdfContent = Pdf::loadView('pdf.order', [
            'order' => $order,
        ])
            ->setPaper('a4')
            ->output();

        Mail::to($order->customer->email)->send(new OrderQuoteMail($order, $pdfContent));

        $order->forceFill([
            'status' => Order::STATUS_SENT,
        ])->save();
    }
}
