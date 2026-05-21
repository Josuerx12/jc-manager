<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Orçamento JCDEV</title>
</head>
<body style="margin: 0; padding: 0; background: #f8fafc; color: #0f172a; font-family: Arial, sans-serif;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background: #f8fafc; padding: 32px 0;">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width: 600px; max-width: calc(100% - 32px); background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
          <tr>
            <td style="padding: 28px; background: #0f172a; color: #ffffff;">
              <div style="font-size: 24px; font-weight: 800;">JCDEV</div>
              <div style="margin-top: 6px; color: #cbd5e1;">Orçamento de produtos e serviços</div>
            </td>
          </tr>
          <tr>
            <td style="padding: 28px;">
              <p style="margin: 0 0 16px; font-size: 16px;">Olá, {{ $order->customer?->name }}.</p>
              <p style="margin: 0 0 16px; line-height: 1.7; color: #475569;">
                Segue em anexo o orçamento solicitado com o resumo de produtos, serviços, descontos aplicados e valor total.
              </p>
              <p style="margin: 0 0 20px; line-height: 1.7; color: #475569;">
                Total do orçamento: <strong style="color: #0f172a;">{{ \App\Services\OrderPricingService::formatMoney($order->total_amount) }}</strong>
              </p>
              <p style="margin: 0; line-height: 1.7; color: #475569;">
                Qualquer dúvida, responda este e-mail para continuarmos o atendimento.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding: 20px 28px; background: #f8fafc; color: #64748b; font-size: 13px;">
              JCDEV - Sites, sistemas e engenharia de software sob medida.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
