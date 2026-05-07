<div>
<div class="page-header">
    <h1>Statistik & Analitik</h1>
    <p>Analisis performa restoran: menu terlaris, jam sibuk, dan metrik operasional</p>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-title"><i class="fas fa-filter" style="color:var(--maranara);margin-right:8px"></i>Filter Periode</div>
    <form wire:submit.prevent="generateStats">
        <div style="display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap;">
            <div style="flex:1;min-width:160px;">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" wire:model="startDate" class="form-input">
                @error('startDate') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div style="flex:1;min-width:160px;">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" wire:model="endDate" class="form-input">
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

@if(count($stats) > 0)
<!-- Summary -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
    <div class="stat-card maranara-card">
        <div class="stat-icon"><i class="fas fa-money-bill-trend-up"></i></div>
        <div class="stat-value" style="font-size:20px;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan</div>
    </div>
    <div class="stat-card salmon-card">
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
        <div class="stat-value">{{ $stats['total_orders'] }}</div>
        <div class="stat-label">Total Order</div>
    </div>
    <div class="stat-card olive-card">
        <div class="stat-icon"><i class="fas fa-stopwatch"></i></div>
        <div class="stat-value" style="font-size:22px;">{{ number_format($stats['avg_cook_time'], 1) }}<span style="font-size:14px;"> mnt</span></div>
        <div class="stat-label">Rata-rata Waktu Masak</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <!-- Top Menu -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-trophy" style="color:var(--lime);margin-right:8px"></i>Top 10 Menu Terlaris
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach($topMenus as $index => $menu)
                <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:#fdf5ed;border-radius:9px;">
                    <div style="width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;
                        background:{{ $index < 3 ? 'var(--maranara)' : 'rgba(142,40,12,0.1)' }};
                        color:{{ $index < 3 ? 'var(--parmesan)' : 'var(--maranara)' }};">
                        {{ $index + 1 }}
                    </div>
                    <div style="flex:1;font-size:13.5px;font-weight:600;color:var(--olive-dark);">{{ $menu->name }}</div>
                    <div style="font-size:13px;font-family:'Roboto Mono',monospace;font-weight:700;color:var(--maranara);">
                        {{ $menu->total_sold }} <span style="font-size:11px;color:#9a7060;font-weight:400;">porsi</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Peak Hours -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-clock" style="color:var(--salmon);margin-right:8px"></i>Jam Tersibuk
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;">
            @foreach($peakHours as $hour)
                @php
                    $maxCount = $peakHours->max('count');
                    $pct = $maxCount > 0 ? ($hour->count / $maxCount) * 100 : 0;
                @endphp
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:56px;font-size:12px;font-family:'Roboto Mono',monospace;color:var(--olive-dark);flex-shrink:0;">{{ str_pad($hour->hour, 2, '0', STR_PAD_LEFT) }}:00</div>
                    <div style="flex:1;background:#f5ebe0;border-radius:4px;height:22px;overflow:hidden;">
                        <div style="height:100%;width:{{ $pct }}%;background:{{ $pct > 70 ? 'var(--maranara)' : ($pct > 40 ? 'var(--salmon)' : 'var(--lime)') }};border-radius:4px;display:flex;align-items:center;padding-left:8px;">
                            <span style="font-size:11px;font-weight:600;color:{{ $pct > 20 ? 'white' : 'transparent' }};">{{ $hour->count }}</span>
                        </div>
                    </div>
                    <div style="width:40px;text-align:right;font-size:12px;font-family:'Roboto Mono',monospace;color:#9a7060;">{{ $hour->count }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@else
<div class="card" style="text-align:center;padding:60px;">
    <i class="fas fa-chart-bar" style="font-size:52px;opacity:0.15;color:var(--maranara);margin-bottom:16px;"></i>
    <p style="font-size:16px;font-weight:600;color:#9a7060;">Belum ada data statistik</p>
    <p style="font-size:13px;color:#b0a090;margin-top:4px;">Pilih periode dan klik Analisis</p>
</div>
@endif

<style>
    .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
    .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
</style>
</div>
