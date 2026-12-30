@php use App\Support\Format; @endphp
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <title>Pagamento confirmado — {{ $order->reference }}</title>
</head>
<body style="margin:0;padding:24px;background:#f3f3f3;font-family:Arial,Helvetica,sans-serif;color:#0a0a0a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;margin:0 auto;background:#ffffff;border:2px solid #0a0a0a;border-radius:6px;overflow:hidden;">
        <tr>
            <td style="background:#0a0a0a;color:#ffffff;padding:22px 24px;">
                <p style="margin:0;font-size:20px;font-weight:900;">Mário &amp; Félix</p>
                <p style="margin:4px 0 0;font-size:11px;letter-spacing:0.16em;text-transform:uppercase;color:#d4d4d4;">Madeira e Vigas</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 12px;font-size:15px;">Olá <strong>{{ $order->customer_name }}</strong>,</p>
                <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#333333;">
                    Confirmamos a receção da sua transferência bancária no valor de <strong>{{ Format::eur($payment->amount) }}</strong> referente à encomenda <strong>{{ $order->reference }}</strong>.
                </p>
                <p style="margin:0 0 18px;font-size:14px;line-height:1.5;color:#333333;">
                    A sua encomenda encontra-se agora <strong>em processamento</strong>. Entraremos em contacto assim que a expedição em palete seja agendada.
                </p>
                <p style="margin:18px 0 0;font-size:12px;color:#737373;border-top:1px solid #e5e5e5;padding-top:14px;">
                    Mário &amp; Félix – Comércio de Madeiras, Lda. · NIPC 509697232<br>
                    Rua Manuel Simões, nº 3, Brejos do Assa, 2950-057 Palmela, Setúbal, Portugal
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
