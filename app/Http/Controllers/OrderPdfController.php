<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class OrderPdfController extends Controller
{
    public function __invoke(Order $order): Response
    {
        $order->load(['customer', 'coupon', 'orderProducts.product', 'orderServices.service']);

        return Pdf::loadView('pdf.order', [
            'order' => $order,
        ])
            ->setPaper('a4')
            ->download("orcamento-{$order->id}.pdf");
    }
}
