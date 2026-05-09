<div>
<div class="page-header">
    <h1>Proses Pembayaran</h1>
    <p>Pilih order yang siap dibayar, lalu proses transaksi</p>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">
    <!-- Order List -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-clipboard-check" style="color:var(--maranara);margin-right:8px"></i>
            Order Siap Dibayar
        </div>

        @if($orders->count() > 0)
            <div style="display:flex;flex-direction:column;gap:10px;">
                @foreach($orders as $order)
                    <div wire:click="selectOrder({{ $order->id }})"
                         style="padding:16px;border-radius:12px;border:2px solid {{ $selectedOrder && $selectedOrder->id == $order->id ? 'var(--maranara)' : '#f0e0d0' }};background:{{ $selectedOrder && $selectedOrder->id == $order->id ? '#fff8f0' : 'white' }};cursor:pointer;transition:all 0.2s;"
                         onmouseover="this.style.borderColor='var(--salmon)'"
                         onmouseout="this.style.borderColor='{{ $selectedOrder && $selectedOrder->id == $order->id ? 'var(--maranara)' : '#f0e0d0' }}'">
                        <div style="display:flex;justify-content:space-between;align-items:start;">
                            <div>
                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                    <div style="width:32px;height:32px;background:var(--maranara);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--parmesan);font-size:14px;font-weight:700;font-family:'Roboto Mono',monospace;">
                                        {{ $order->table->number }}
                                    </div>
                                    <div>
                                        <div style="font-size:14px;font-weight:700;color:var(--olive-dark);">Meja {{ $order->table->number }}</div>
                                        <div style="font-size:12px;color:#9a7060;">{{ $order->orderDetails->count() }} item · {{ $order->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                                <div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:8px;">
                                    @foreach($order->orderDetails->take(3) as $detail)
                                        <span style="font-size:11px;background:#f5ebe0;color:var(--olive);padding:3px 8px;border-radius:6px;">
                                            {{ $detail->quantity }}x {{ $detail->menu->name }}
                                        </span>
                                    @endforeach
                                    @if($order->orderDetails->count() > 3)
                                        <span style="font-size:11px;color:#9a7060;">+{{ $order->orderDetails->count() - 3 }} lagi</span>
                                    @endif
                                </div>
                            </div>
                            <div style="text-align:right;flex-shrink:0;margin-left:12px;">
                                <div style="font-size:16px;font-weight:800;color:var(--maranara);font-family:'Roboto Mono',monospace;">
                                    Rp {{ number_format($order->total + $order->tax, 0, ',', '.') }}
                                </div>
                                @if($selectedOrder && $selectedOrder->id == $order->id)
                                    <span class="badge badge-available" style="margin-top:4px;font-size:10.5px;">Dipilih</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align:center;padding:48px;color:#9a7060;">
                <i class="fas fa-cash-register" style="font-size:40px;opacity:0.25;margin-bottom:12px;"></i>
                <p style="font-size:13.5px;">Tidak ada order yang siap dibayar.</p>
            </div>
        @endif
    </div>

    <!-- Payment Form -->
    <div class="card" style="position:sticky;top:80px;">
        <div class="card-title">
            <i class="fas fa-wallet" style="color:var(--maranara);margin-right:8px"></i>Detail Pembayaran
        </div>

        @if($selectedOrder)
            <!-- Order Detail -->
            <div style="background:#fdf5ed;border-radius:10px;padding:14px;margin-bottom:16px;border:1px solid #f0e0d0;">
                <div style="font-size:13px;font-weight:700;color:var(--maranara-dark);margin-bottom:10px;">
                    <i class="fas fa-chair" style="margin-right:6px;"></i>Meja {{ $selectedOrder->table->number }}
                </div>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    @foreach($selectedOrder->orderDetails as $detail)
                        <div style="display:flex;justify-content:space-between;font-size:13px;">
                            <span style="color:var(--olive-dark);">{{ $detail->quantity }}× {{ $detail->menu->name }}</span>
                            <span style="font-family:'Roboto Mono',monospace;color:var(--olive);">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <hr style="border:none;border-top:1px solid #e8d0c0;margin:10px 0;">
                <div style="display:flex;justify-content:space-between;font-size:12.5px;color:#9a7060;margin-bottom:4px;">
                    <span>Subtotal</span>
                    <span style="font-family:'Roboto Mono',monospace;">Rp {{ number_format($selectedOrder->total, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:12.5px;color:#9a7060;margin-bottom:8px;">
                    <span>Pajak (10%)</span>
                    <span style="font-family:'Roboto Mono',monospace;">Rp {{ number_format($selectedOrder->tax, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:17px;font-weight:800;color:var(--maranara);">
                    <span>Total</span>
                    <span style="font-family:'Roboto Mono',monospace;">Rp {{ number_format($selectedOrder->total + $selectedOrder->tax, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="form-group">
                <label class="form-label">Metode Pembayaran</label>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;">
                    @foreach(['Tunai','QRIS','Kartu'] as $method)
                        <label style="cursor:pointer;">
                            <input type="radio" wire:model="paymentMethod" value="{{ $method }}" style="display:none;">
                            <div style="padding:10px;text-align:center;border-radius:9px;border:2px solid {{ $paymentMethod == $method ? 'var(--maranara)' : '#e8d0c0' }};background:{{ $paymentMethod == $method ? 'rgba(142,40,12,0.06)' : 'white' }};font-size:12.5px;font-weight:600;color:{{ $paymentMethod == $method ? 'var(--maranara)' : 'var(--olive-dark)' }};transition:all 0.15s;">
                                <i class="fas fa-{{ $method == 'Tunai' ? 'money-bill-wave' : ($method == 'QRIS' ? 'qrcode' : 'credit-card') }}" style="display:block;margin-bottom:4px;font-size:16px;"></i>
                                {{ $method }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Jumlah Bayar</label>
                <input type="number" wire:model="amountPaid" class="form-input"
                       placeholder="0" style="font-family:'Roboto Mono',monospace;font-size:16px;font-weight:700;">
                @error('amountPaid') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            @if($change > 0)
                <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.2);border-radius:10px;padding:12px 14px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:#15803d;font-weight:600;"><i class="fas fa-coins" style="margin-right:6px;"></i>Kembalian</span>
                    <span style="font-size:16px;font-weight:800;color:#15803d;font-family:'Roboto Mono',monospace;">Rp {{ number_format($change, 0, ',', '.') }}</span>
                </div>
            @endif

            <button wire:click="processPayment" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;font-size:15px;">
                <i class="fas fa-check-circle"></i> Proses Pembayaran
            </button>
        @else
            <div style="text-align:center;padding:40px 16px;color:#9a7060;">
                <i class="fas fa-hand-pointer" style="font-size:36px;opacity:0.25;margin-bottom:12px;"></i>
                <p style="font-size:13px;">Pilih order di sebelah kiri untuk memulai pembayaran.</p>
            </div>
        @endif
    </div>
</div>

<hr style="border:none;border-top:2px solid #f0e0d0;margin:32px 0;">

<!-- Riwayat Transaksi -->
<div class="card">
    <div class="card-title">
        <i class="fas fa-clock-rotate" style="color:var(--olive);margin-right:8px"></i>Riwayat Transaksi (20 Terakhir)
    </div>
    @if($paidOrders->count() > 0)
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Meja</th>
                    <th>Total</th>
                    <th>Waktu</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paidOrders as $order)
                    <tr>
                        <td style="font-family:'Roboto Mono',monospace;font-weight:600;">{{ $order->order_number }}</td>
                        <td>Meja {{ $order->table->number ?? '-' }}</td>
                        <td style="font-family:'Roboto Mono',monospace;font-weight:700;color:var(--maranara);">Rp {{ number_format($order->total + $order->tax, 0, ',', '.') }}</td>
                        <td style="font-family:'Roboto Mono',monospace;font-size:12px;color:#9a7060;">{{ $order->created_at->format('d M H:i') }}</td>
                        <td><span class="badge badge-done"><i class="fas fa-circle-check"></i> Lunas</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="text-align:center;padding:32px;color:#9a7060;">
        <i class="fas fa-receipt" style="font-size:32px;opacity:0.2;margin-bottom:8px;"></i>
        <p style="font-size:13px;">Belum ada transaksi lunas.</p>
    </div>
    @endif
</div>

<style>
    .form-group{margin-bottom:12px;}
    .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
    .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
    .data-table{width:100%;border-collapse:collapse;font-size:13px;}
    .data-table th{padding:10px 12px;text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#9a7060;border-bottom:2px solid #f0e0d0;}
    .data-table td{padding:10px 12px;border-bottom:1px solid #f5ebe0;}
    .data-table tr:last-child td{border-bottom:none;}
    .data-table tbody tr:hover{background:#fdf5ed;}
</style>
</div>
