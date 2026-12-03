<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Penjualan SembakoKu</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
      color: #1e293b;
      background: #ffffff;
      padding: 24px;
      font-size: 11px;
      line-height: 1.4;
    }
    .header {
      border-bottom: 2px solid #16a34a;
      padding-bottom: 14px;
      margin-bottom: 18px;
    }
    .header table {
      width: 100%;
      border-collapse: collapse;
    }
    .header td {
      vertical-align: middle;
      border: none;
    }
    .brand-title {
      font-size: 20px;
      font-weight: bold;
      color: #16a34a;
      letter-spacing: -0.5px;
    }
    .brand-subtitle {
      font-size: 10px;
      color: #64748b;
      margin-top: 2px;
    }
    .report-title {
      text-align: right;
    }
    .report-title h2 {
      font-size: 14px;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .report-title .meta {
      font-size: 10px;
      color: #64748b;
      margin-top: 3px;
    }

    /* Summary cards */
    .summary-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 18px;
    }
    .summary-card {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 10px 14px;
      text-align: center;
      width: 32%;
    }
    .summary-card .label {
      font-size: 9px;
      text-transform: uppercase;
      color: #64748b;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .summary-card .value {
      font-size: 15px;
      font-weight: bold;
      color: #0f172a;
      margin-top: 4px;
    }
    .summary-card .value.green {
      color: #16a34a;
    }

    /* Data table */
    .data-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
    }
    .data-table th {
      background: #f1f5f9;
      color: #334155;
      font-weight: 700;
      text-align: left;
      padding: 7px 8px;
      font-size: 10px;
      border: 1px solid #cbd5e1;
      text-transform: uppercase;
    }
    .data-table td {
      padding: 6px 8px;
      border: 1px solid #e2e8f0;
      font-size: 10px;
      vertical-align: top;
    }
    .data-table tr:nth-child(even) {
      background: #fafafa;
    }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .font-bold { font-weight: bold; }

    .badge {
      display: inline-block;
      padding: 2px 6px;
      border-radius: 4px;
      font-size: 8.5px;
      font-weight: bold;
    }
    .badge-success { background: #dcfce7; color: #166534; }
    .badge-primary { background: #dbeafe; color: #1e40af; }
    .badge-warning { background: #fef3c7; color: #92400e; }

    /* Footer & Sign */
    .footer {
      margin-top: 24px;
      border-top: 1px solid #e2e8f0;
      padding-top: 12px;
    }
    .footer table {
      width: 100%;
      border-collapse: collapse;
    }
    .footer td {
      border: none;
      font-size: 9.5px;
      color: #64748b;
    }
    .signature-box {
      text-align: right;
      font-size: 10px;
    }
    .signature-space {
      height: 40px;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="header">
    <table>
      <tr>
        <td style="width: 55%;">
          <div class="brand-title">SembakoKu</div>
          <div class="brand-subtitle">Platform E-Commerce Kebutuhan Pokok & Sembako Digital</div>
        </td>
        <td class="report-title" style="width: 45%;">
          <h2>Laporan Penjualan</h2>
          <div class="meta"><strong>Periode:</strong> {{ $periodLabel }}</div>
          <div class="meta">Dicetak: {{ $printedAt }}</div>
        </td>
      </tr>
    </table>
  </div>

  <!-- Summary Cards -->
  <table class="summary-table">
    <tr>
      <td class="summary-card">
        <div class="label">Total Omzet Penjualan</div>
        <div class="value green">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
      </td>
      <td style="width: 2%;"></td>
      <td class="summary-card">
        <div class="label">Total Transaksi Selesai</div>
        <div class="value">{{ number_format($totalOrders, 0, ',', '.') }} Pesanan</div>
      </td>
      <td style="width: 2%;"></td>
      <td class="summary-card">
        <div class="label">Rata-Rata per Transaksi</div>
        <div class="value">Rp{{ number_format($avgTransaction, 0, ',', '.') }}</div>
      </td>
    </tr>
  </table>

  <!-- Order Table -->
  <table class="data-table">
    <thead>
      <tr>
        <th style="width: 4%;" class="text-center">No</th>
        <th style="width: 15%;">Kode Pesanan / Tgl</th>
        <th style="width: 18%;">Pelanggan</th>
        <th style="width: 15%;">Metode Pembayaran</th>
        <th style="width: 28%;">Rincian Komoditas</th>
        <th style="width: 9%;" class="text-center">Status</th>
        <th style="width: 11%;" class="text-right">Total (Rp)</th>
      </tr>
    </thead>
    <tbody>
      @forelse($orders as $index => $order)
        @php
          $itemsText = $order->items->map(function($it) {
            return $it->product_name . ' (' . $it->qty . 'x)';
          })->implode(', ');
        @endphp
        <tr>
          <td class="text-center">{{ $index + 1 }}</td>
          <td>
            <strong>{{ $order->order_code }}</strong><br>
            <span style="font-size: 8.5px; color: #64748b;">
              {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '-' }}
            </span>
          </td>
          <td>
            <strong>{{ $order->customer_name }}</strong><br>
            <span style="font-size: 8.5px; color: #64748b;">{{ $order->customer_phone ?: '-' }}</span>
          </td>
          <td>
            {{ $order->payment_method }}
            @if($order->payment_bank)
              <br><span style="font-size: 8.5px; color: #64748b;">({{ $order->payment_bank }})</span>
            @endif
          </td>
          <td style="font-size: 9px; color: #334155;">
            {{ $itemsText ?: '-' }}
          </td>
          <td class="text-center">
            @if($order->order_status === 'Selesai')
              <span class="badge badge-success">Selesai</span>
            @elseif($order->order_status === 'Dibayar' || $order->order_status === 'Diproses')
              <span class="badge badge-primary">{{ $order->order_status }}</span>
            @else
              <span class="badge badge-warning">{{ $order->order_status }}</span>
            @endif
          </td>
          <td class="text-right font-bold">
            Rp{{ number_format($order->grand_total, 0, ',', '.') }}
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center" style="padding: 20px; color: #94a3b8;">
            Tidak ada transaksi penjualan pada periode ini.
          </td>
        </tr>
      @endforelse
      @if(count($orders) > 0)
        <tr style="background: #f8fafc;">
          <td colspan="6" class="text-right font-bold" style="padding: 8px;">TOTAL OMZET BERSIH</td>
          <td class="text-right font-bold" style="color: #16a34a; font-size: 11px; padding: 8px;">
            Rp{{ number_format($totalRevenue, 0, ',', '.') }}
          </td>
        </tr>
      @endif
    </tbody>
  </table>

  <!-- Footer -->
  <div class="footer">
    <table>
      <tr>
        <td style="width: 60%; vertical-align: bottom;">
          <p>Dokumen ini dicetak secara otomatis dari Sistem Administrasi SembakoKu.</p>
          <p>© {{ date('Y') }} Toko SembakoKu. Seluruh hak cipta dilindungi.</p>
        </td>
        <td class="signature-box" style="width: 40%;">
          <p>Penanggung Jawab Toko,</p>
          <div class="signature-space"></div>
          <p><strong>( Administrator SembakoKu )</strong></p>
        </td>
      </tr>
    </table>
  </div>

</body>
</html>
