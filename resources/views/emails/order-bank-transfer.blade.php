@php use App\Support\Format; @endphp
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <title>Encomenda {{ $order->reference }}</title>
</head>
<body style="margin:0;padding:24px;background:#f3f3f3;font-family:Arial,Helvetica,sans-serif;color:#0a0a0a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;margin:0 auto;background:#ffffff;border:2px solid #0a0a0a;border-radius:6px;overflow:hidden;">
        <tr>
            <td style="background:#0a0a0a;color:#ffffff;padding:22px 24px;">
                <p style="margin:0;font-size:20px;font-weight:900;letter-spacing:-0.02em;">Mário &amp; Félix</p>
                <p style="margin:4px 0 0;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;color:#d4d4d4;">Madeira e Vigas</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;font-size:15px;">Olá <strong>{{ $order->customer_name }}</strong>,</p>
                <p style="margin:0 0 18px;font-size:14px;line-height:1.5;color:#333333;">
                    Recebemos a sua encomenda <strong>{{ $order->reference }}</strong>. Para que possamos iniciar a preparação e entrega em palete, efetue a transferência bancária com os dados abaixo:
                </p>

                <table width="100%" cellpadding="10" cellspacing="0" style="background:#f3f3f3;border:2px solid #0a0a0a;border-radius:6px;margin-bottom:20px;font-size:13px;">
                    <tr>
                        <td colspan="2" style="background:#dc2626;color:#ffffff;font-weight:800;text-transform:uppercase;font-size:12px;">
                            Dados para Transferência Bancária
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;width:38%;">IBAN</td>
                        <td style="font-family:monospace;font-size:14px;font-weight:700;">{{ $instructions['iban'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;">Titular</td>
                        <td>{{ $instructions['beneficiary'] ?? 'Mário & Félix – Comércio de Madeiras, Lda.' }}</td>
                    </tr>
                    @if (! empty($instructions['bic']))
                        <tr>
                            <td style="font-weight:700;">BIC</td>
                            <td style="font-family:monospace;">{{ $instructions['bic'] }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="font-weight:700;">Motivo</td>
                        <td style="font-family:monospace;font-weight:900;color:#dc2626;">{{ $instructions['motif'] ?? $order->reference }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;">Montante exato</td>
                        <td style="font-size:16px;font-weight:900;">{{ Format::eur($order->total) }}</td>
                    </tr>
                </table>

                <p style="margin:0 0 16px;font-size:13px;color:#525252;">
                    {{ $instructions['note'] ?? 'Indique a referência da sua encomenda na descrição da transferência. A encomenda será processada após confirmação da receção do pagamento.' }}
                </p>

                <p style="margin:0 0 8px;font-size:14px;font-weight:800;">Resumo da encomenda</p>
                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin-bottom:16px;">
                    @foreach ($order->items as $item)
                        <tr style="border-bottom:1px solid #e5e5e5;">
                            <td>{{ $item->product_name }} ({{ $item->variant_label }}) × {{ $item->quantity }}</td>
                            <td align="right" style="font-weight:700;">{{ Format::eur($item->line_total) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="padding-top:8px;">Envio ({{ $order->shipping_method_name }})</td>
                        <td align="right" style="padding-top:8px;">{{ Format::eur($order->shipping_amount) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:900;font-size:15px;padding-top:6px;">Total (IVA incluído)</td>
                        <td align="right" style="font-weight:900;font-size:15px;color:#dc2626;padding-top:6px;">{{ Format::eur($order->total) }}</td>
                    </tr>
                </table>

                <div style="margin:18px 0 0;padding:12px 14px;background:#fef2f2;border-left:4px solid #dc2626;border-radius:4px;font-size:13px;line-height:1.5;color:#0a0a0a;">
                    <strong>NB:</strong> Após efetuar a transferência bancária, por favor envie o <strong>comprovativo de pagamento</strong> por e-mail (respondendo diretamente a esta mensagem para <a href="mailto:infomariofelix@gmail.com" style="color:#dc2626;font-weight:700;">infomariofelix@gmail.com</a>), indicando a referência <strong>{{ $instructions['motif'] ?? $order->reference }}</strong>, para agilizarmos a validação e o envio.
                </div>

                <p style="margin:18px 0 0;font-size:12px;color:#737373;border-top:1px solid #e5e5e5;padding-top:14px;">
                    Mário &amp; Félix – Comércio de Madeiras, Lda. · NIPC 509697232<br>
                    Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal<br>
                    Telefone: +351 912 254 582 · E-mail: infomariofelix@gmail.com
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
