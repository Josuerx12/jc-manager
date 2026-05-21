<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Orçamento JCDEV</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      color: #0f172a;
      font-family: DejaVu Sans, sans-serif;
      font-size: 13px;
      line-height: 1.5;
    }

    .header {
      padding: 28px;
      color: #ffffff;
      background: #0f172a;
    }

    .brand {
      font-size: 28px;
      font-weight: 800;
      letter-spacing: 0;
    }

    .subtitle {
      margin-top: 6px;
      color: #cbd5e1;
    }

    .meta {
      margin-top: 18px;
      width: 100%;
    }

    .meta td {
      padding: 4px 0;
      color: #e2e8f0;
    }

    .content {
      padding: 28px;
    }

    h2 {
      margin: 0 0 12px;
      font-size: 16px;
    }

    .box {
      margin-bottom: 22px;
      padding: 16px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      padding: 10px;
      color: #475569;
      font-size: 11px;
      text-align: left;
      text-transform: uppercase;
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
    }

    td {
      padding: 10px;
      border-bottom: 1px solid #e2e8f0;
      vertical-align: top;
    }

    .right {
      text-align: right;
    }

    .summary {
      margin-left: auto;
      width: 280px;
    }

    .summary td {
      padding: 8px 0;
      border: 0;
    }

    .summary .total td {
      padding-top: 12px;
      font-size: 18px;
      font-weight: 800;
      border-top: 2px solid #0f172a;
    }

    .muted {
      color: #64748b;
    }

    .footer {
      position: fixed;
      right: 28px;
      bottom: 18px;
      left: 28px;
      color: #94a3b8;
      font-size: 11px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="header">
    <div class="brand">JCDEV</div>
    <div class="subtitle">Orçamento de produtos e serviços</div>
    <table class="meta">
      <tr>
        <td><strong>Orçamento:</strong> #{{ substr($order->id, 0, 8) }}</td>
        <td class="right"><strong>Emitido em:</strong> {{ $order->created_at?->format('d/m/Y') }}</td>
      </tr>
      <tr>
        <td><strong>Status:</strong> {{ \App\Models\Order::statusOptions()[$order->status] ?? $order->status }}</td>
        <td class="right"><strong>Validade:</strong> {{ $order->valid_until?->format('d/m/Y') ?? 'A combinar' }}</td>
      </tr>
    </table>
  </div>

  <div class="content">
    <div class="box">
      <h2>Cliente</h2>
      <strong>{{ $order->customer?->name }}</strong><br>
      <span class="muted">{{ $order->customer?->email }}</span><br>
      <span class="muted">{{ $order->customer?->phone }}</span>
    </div>

    @if ($order->orderProducts->isNotEmpty())
      <div class="box">
        <h2>Produtos</h2>
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th class="right">Qtd.</th>
              <th class="right">Valor un.</th>
              <th class="right">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->orderProducts as $item)
              <tr>
                <td>{{ $item->item_name ?? $item->product?->name }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">{{ \App\Services\OrderPricingService::formatMoney($item->unit_price) }}</td>
                <td class="right">{{ \App\Services\OrderPricingService::formatMoney($item->total_amount) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    @if ($order->orderServices->isNotEmpty())
      <div class="box">
        <h2>Serviços</h2>
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th class="right">Qtd.</th>
              <th class="right">Valor un.</th>
              <th class="right">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->orderServices as $item)
              <tr>
                <td>{{ $item->item_name ?? $item->service?->name }}</td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">{{ \App\Services\OrderPricingService::formatMoney($item->unit_price) }}</td>
                <td class="right">{{ \App\Services\OrderPricingService::formatMoney($item->total_amount) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <table class="summary">
      <tr>
        <td>Subtotal</td>
        <td class="right">{{ \App\Services\OrderPricingService::formatMoney($order->subtotal_amount) }}</td>
      </tr>
      <tr>
        <td>Desconto @if ($order->coupon) <span class="muted">({{ $order->coupon->code }})</span> @endif</td>
        <td class="right">- {{ \App\Services\OrderPricingService::formatMoney($order->discount_amount) }}</td>
      </tr>
      <tr class="total">
        <td>Total</td>
        <td class="right">{{ \App\Services\OrderPricingService::formatMoney($order->total_amount) }}</td>
      </tr>
    </table>

    @if ($order->notes)
      <div class="box" style="margin-top: 26px;">
        <h2>Observações</h2>
        {!! nl2br(e($order->notes)) !!}
      </div>
    @endif
  </div>

  <div class="footer">
    JCDEV - Sites, sistemas e engenharia de software sob medida.
  </div>
</body>
</html>
