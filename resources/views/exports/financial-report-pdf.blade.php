<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Nyemil Saji</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; text-align: center; color: #8E280C; margin-bottom: 4px; }
        h2 { font-size: 14px; text-align: center; color: #746803; margin-top: 0; font-weight: 400; }
        .summary { display: flex; justify-content: space-between; margin: 20px 0; padding: 12px; background: #f5ebe0; border-radius: 6px; }
        .summary-item { text-align: center; flex: 1; }
        .summary-label { font-size: 10px; text-transform: uppercase; color: #9a7060; }
        .summary-value { font-size: 16px; font-weight: 700; color: #4A4302; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background: #8E280C; color: white; padding: 8px 10px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px 10px; border-bottom: 1px solid #f0e0d0; font-size: 11px; }
        .text-right { text-align: right; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #9a7060; }
    </style>
</head>
<body>
    <h1>Nyemil Saji</h1>
    <h2>Laporan Keuangan — {{ $period }}</h2>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-label">Total Pendapatan</div>
            <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Total Pajak</div>
            <div class="summary-value">Rp {{ number_format($totalTax, 0, ',', '.') }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Total Order</div>
            <div class="summary-value">{{ $totalOrders }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Rata-rata / Order</div>
            <div class="summary-value">Rp {{ number_format($averageOrder, 0, ',', '.') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Meja</th>
                <th>Item</th>
                <th class="text-right">Total</th>
                <th class="text-right">Pajak</th>
                <th class="text-right">Grand Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>Meja {{ $order->table->number ?? '-' }}</td>
                <td>
                    @foreach($order->orderDetails as $detail)
                        {{ $detail->quantity }}x {{ $detail->menu->name }}@if(!$loop->last), @endif
                    @endforeach
                </td>
                <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($order->total + $order->tax, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d/m/Y H:i') }} — Sistem Manajemen Restoran Nyemil Saji
    </div>
</body>
</html>
