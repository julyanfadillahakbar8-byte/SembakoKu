<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $notifTitle }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; background-color: #f8fafc; margin: 0; padding: 24px;">
  <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px;">
    <h2 style="margin: 0 0 12px; color: #166534;">{{ $notifTitle }}</h2>
    <p style="margin: 0 0 14px; font-size: 14px;">Halo {{ $user->name }},</p>
    <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.6;">{{ $notifMessage }}</p>

    @if($order)
      <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 14px; font-size: 13px; line-height: 1.6;">
        <div><strong>Kode Pesanan:</strong> {{ $order->order_code }}</div>
        <div><strong>Status Pesanan:</strong> {{ $order->order_status }}</div>
        <div><strong>Metode Pembayaran:</strong> {{ $order->payment_method }}</div>
        <div><strong>Total:</strong> Rp{{ number_format((float) $order->grand_total, 0, ',', '.') }}</div>
        @if($order->tracking_number)
          <div><strong>Nomor Resi:</strong> {{ $order->tracking_number }}</div>
        @endif
      </div>
    @endif

    <p style="margin: 18px 0 0; font-size: 12px; color: #64748b;">
      Email ini dikirim berdasarkan preferensi Notifikasi WhatsApp &amp; Email di akun SembakoKu Anda.
    </p>
  </div>
</body>
</html>
