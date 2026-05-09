<div wire:poll.30s>
    <div class="page-header">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, {{ auth()->user()->name }}.</p>
    </div>

    <!-- 1. Filter Periode Analitik -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-title"><i class="fas fa-filter" style="color:var(--maranara);margin-right:8px"></i>Filter Periode Analitik</div>
        <form wire:submit.prevent="generateStats">
            <div style="display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap;">
                <div style="min-width:140px;">
                    <label class="form-label">Cepat</label>
                    <select wire:model="filterPeriod" class="form-input">
                        <option value="hari">Hari Ini</option>
                        <option value="bulan">Bulan Ini</option>
                        <option value="tahun">Tahun Ini</option>
                        <option value="custom">Kustom</option>
                    </select>
                </div>
                <div style="flex:1;min-width:160px;">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" wire:model="startDate" class="form-input"
                           {{ $filterPeriod !== 'custom' ? 'disabled' : '' }}>
                    @error('startDate') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div style="flex:1;min-width:160px;">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" wire:model="endDate" class="form-input"
                           {{ $filterPeriod !== 'custom' ? 'disabled' : '' }}>
                    @error('endDate') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-chart-line"></i> Analisis
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- 2. Card Ringkasan Informasi (satu baris) -->
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:24px;">
        <div class="stat-card maranara-card">
            <div class="stat-icon"><i class="fas fa-chair"></i></div>
            <div class="stat-value">{{ $totalTables }}</div>
            <div class="stat-label">Total Meja</div>
        </div>
        <div class="stat-card olive-card">
            <div class="stat-icon"><i class="fas fa-bowl-food"></i></div>
            <div class="stat-value">{{ $totalMenus }}</div>
            <div class="stat-label">Total Menu</div>
        </div>
        <div class="stat-card maranara-card">
            <div class="stat-icon"><i class="fas fa-money-bill-trend-up"></i></div>
            <div class="stat-value" style="font-size:20px;">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
        <div class="stat-card salmon-card">
            <div class="stat-icon"><i class="fas fa-receipt"></i></div>
            <div class="stat-value">{{ $stats['total_orders'] ?? 0 }}</div>
            <div class="stat-label">Total Order</div>
        </div>
        <div class="stat-card olive-card">
            <div class="stat-icon"><i class="fas fa-stopwatch"></i></div>
            <div class="stat-value" style="font-size:22px;">{{ number_format($stats['avg_cook_time'] ?? 0, 1) }}<span style="font-size:14px;"> mnt</span></div>
            <div class="stat-label">Rata-rata Waktu Masak</div>
        </div>
    </div>

    <!-- 3. Grafik Visual -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
        <!-- Top Menu Pie Chart -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-trophy" style="color:var(--lime);margin-right:8px"></i>Top 10 Menu Terlaris
            </div>
            @if(count($stats) > 0)
            <div wire:key="menuChart-{{ $startDate }}-{{ $endDate }}"
                 style="position:relative;height:320px;display:flex;align-items:center;justify-content:center;">
                <canvas x-init="
                    $nextTick(() => {
                        let labels = @js($topMenus->pluck('name')->toArray());
                        let values = @js($topMenus->pluck('total_sold')->toArray());
                        let palette = ['#8E280C','#B64926','#746803','#A69B02','#FEF1A5','#C75B3A','#5A5202','#D99B82','#E8C4A0','#4A3A02'];
                        let ctx = $el.getContext('2d');
                        if (window._menuChart) window._menuChart.destroy();
                        window._menuChart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: values,
                                    backgroundColor: palette.slice(0, values.length),
                                    borderWidth: 2,
                                    borderColor: '#fff',
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'right',
                                        labels: {
                                            font: { size: 11 },
                                            padding: 12,
                                            usePointStyle: true,
                                            pointStyle: 'circle',
                                        }
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: ctx => {
                                                let total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                                let pct = ((ctx.parsed / total) * 100).toFixed(1);
                                                return ctx.label + ': ' + ctx.parsed + ' porsi (' + pct + '%)';
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    })
                " id="topMenuChart" style="max-width:100%;max-height:100%;"></canvas>
            </div>
            @else
            <div style="text-align:center;padding:48px;color:#9a7060;">
                <i class="fas fa-chart-pie" style="font-size:40px;opacity:0.2;margin-bottom:8px;"></i>
                <p style="font-size:13px;">Pilih periode dan klik Analisis</p>
            </div>
            @endif
        </div>

        <!-- Peak Hours Chart -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-clock" style="color:var(--salmon);margin-right:8px"></i>Jam Tersibuk
            </div>
            @if(count($stats) > 0)
            <div wire:key="peakChart-{{ $startDate }}-{{ $endDate }}"
                 style="position:relative;height:320px;">
                <canvas x-init="
                    $nextTick(() => {
                        let labels = @js($peakHours->map(fn($h) => str_pad($h->hour, 2, '0', STR_PAD_LEFT).':00')->toArray());
                        let values = @js($peakHours->pluck('count')->toArray());
                        let ctx = $el.getContext('2d');
                        if (window._peakChart) window._peakChart.destroy();
                        window._peakChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Order',
                                    data: values,
                                    backgroundColor: values.map(v =>
                                        v > Math.max(...values) * 0.7 ? '#8E280C' :
                                        v > Math.max(...values) * 0.4 ? '#B64926' : '#A69B02'
                                    ),
                                    borderRadius: 4,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                },
                                scales: {
                                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                                }
                            }
                        });
                    })
                " id="peakHourChart" style="width:100%;height:100%;"></canvas>
            </div>
            @else
            <div style="text-align:center;padding:48px;color:#9a7060;">
                <i class="fas fa-chart-bar" style="font-size:40px;opacity:0.2;margin-bottom:8px;"></i>
                <p style="font-size:13px;">Pilih periode dan klik Analisis</p>
            </div>
            @endif
        </div>
    </div>

    <!-- 4. Status Stok Menu -->
    <div class="card">
        <div class="card-title" style="display:flex;justify-content:space-between;align-items:center;">
            <span>
                <i class="fas fa-boxes-stacked" style="color:var(--maranara);margin-right:8px"></i>
                Status Stok Menu
            </span>
            <a href="{{ route('admin.menu.management') }}" class="btn btn-primary" style="padding:7px 14px;font-size:12px;">
                <i class="fas fa-pen"></i> Kelola Menu & Stok
            </a>
        </div>

        @if($alertCount > 0 || $warningCount > 0)
        <div style="display:flex;gap:14px;margin-bottom:16px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#dc2626;">
                <span style="width:10px;height:10px;border-radius:50%;background:#dc2626;"></span>
                Kritis (&le; {{ $threshold }})
            </div>
            <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#ca8a04;">
                <span style="width:10px;height:10px;border-radius:50%;background:#ca8a04;"></span>
                Mendekati (&le; {{ $threshold + 5 }})
            </div>
            <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#16a34a;">
                <span style="width:10px;height:10px;border-radius:50%;background:#16a34a;"></span>
                Aman
            </div>
        </div>
        @endif

        @if(count($menus) > 0)
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th style="text-align:center;">Stok</th>
                        <th style="text-align:center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        <tr>
                            <td style="font-weight:600;color:var(--olive-dark);">
                                {{ $menu->name }}
                            </td>
                            <td style="color:#9a7060;">{{ $menu->category->name ?? '-' }}</td>
                            <td style="text-align:center;font-weight:700;font-family:'Roboto Mono',monospace;font-size:15px;
                                color:
                                    @if($menu->stock_class === 'danger') #dc2626
                                    @elseif($menu->stock_class === 'warning') #ca8a04
                                    @else #16a34a
                                    @endif
                                ">
                                {{ $menu->stock }}
                            </td>
                            <td style="text-align:center;">
                                <span style="display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:600;
                                    color:
                                        @if($menu->stock_class === 'danger') #dc2626
                                        @elseif($menu->stock_class === 'warning') #ca8a04
                                        @else #16a34a
                                        @endif
                                    ">
                                    <i class="fas {{ $menu->stock_icon }}"></i>
                                    @if($menu->stock_class === 'danger') Kritis
                                    @elseif($menu->stock_class === 'warning') Menipis
                                    @else Aman
                                    @endif
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div style="text-align:center;padding:48px;color:#9a7060;">
                <i class="fas fa-box" style="font-size:40px;opacity:0.25;margin-bottom:12px;"></i>
                <p style="font-size:13.5px;">Belum ada menu.</p>
            </div>
        @endif
    </div>

    <!-- 5. Riwayat Transaksi -->
    <div class="card" style="margin-top:24px;">
        <div class="card-title">
            <i class="fas fa-clock-rotate" style="color:var(--olive);margin-right:8px"></i>Transaksi Terbaru
        </div>
        @if($recentTransactions->count() > 0)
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
                    @foreach($recentTransactions as $order)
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
            <p style="font-size:13px;">Belum ada transaksi.</p>
        </div>
        @endif
    </div>

    <style>
        .data-table{width:100%;border-collapse:collapse;font-size:13px;}
        .data-table th{padding:10px 12px;text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#9a7060;border-bottom:2px solid #f0e0d0;}
        .data-table td{padding:10px 12px;border-bottom:1px solid #f5ebe0;}
        .data-table tr:last-child td{border-bottom:none;}
        .data-table tbody tr:hover{background:#fdf5ed;}
        .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
        .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
        .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
        .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
        select.form-input:disabled, input[type=date].form-input:disabled {
            background:#f0e8e0;color:#b0a090;cursor:not-allowed;border-color:#e0d0c0;
        }
    </style>
</div>
