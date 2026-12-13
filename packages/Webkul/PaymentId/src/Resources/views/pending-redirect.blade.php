<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran {{ $methodTitle }}</title>
</head>
<body style="margin:0;padding:24px;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8fafc;font-family:Arial,sans-serif;">
    <div style="max-width:480px;width:100%;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:32px;box-sizing:border-box;">
        <div style="text-align:center;">
            <div style="width:56px;height:56px;margin:0 auto 16px;background:#ecfdf5;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <span style="font-size:28px;">&#10003;</span>
            </div>
            <h1 style="margin:0 0 8px;font-size:20px;color:#0f172a;">Pesanan Berhasil Dibuat</h1>
            <p style="margin:0;color:#64748b;font-size:14px;">Silakan selesaikan pembayaran via <strong>{{ $methodTitle }}</strong>.</p>
        </div>

        <div style="margin-top:24px;border-top:1px solid #e2e8f0;padding-top:16px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span style="color:#64748b;font-size:14px;">No. Pesanan</span>
                <span style="color:#0f172a;font-size:14px;font-weight:bold;">{{ $order->increment_id }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                <span style="color:#64748b;font-size:14px;">Total</span>
                <span style="color:#0f172a;font-size:14px;font-weight:bold;">{{ core()->formatPrice($order->grand_total) }}</span>
            </div>
            @if ($description)
                <p style="margin:12px 0 0;color:#475569;font-size:13px;line-height:1.6;">{{ $description }}</p>
            @endif
        </div>

        <div style="margin-top:24px;background:#fefce8;border:1px solid #fde047;border-radius:8px;padding:12px 16px;">
            <p style="margin:0;color:#854d0e;font-size:13px;line-height:1.6;">
                Pesanan Anda berstatus <strong>pending</strong> sampai pembayaran dikonfirmasi.
            </p>
        </div>

        <div style="margin-top:24px;text-align:center;">
            <a href="{{ route('shop.home.index') }}" style="display:inline-block;background:#0ea5e9;color:#ffffff;text-decoration:none;font-size:14px;font-weight:bold;padding:12px 32px;border-radius:8px;">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
