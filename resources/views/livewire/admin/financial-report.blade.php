<div>
<div class="page-header">
    <h1>Laporan Keuangan</h1>
    <p>Analisis pendapatan dan transaksi restoran berdasarkan periode</p>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-title">
        <i class="fas fa-filter" style="color:var(--maranara);margin-right:8px"></i>Filter Periode
    </div>
    <form wire:submit.prevent="generateReport">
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
                    <i class="fas fa-magnifying-glass"></i> Generate Laporan
                </button>
            </div>
        </div>
    </form>
</div>

@if(count($reportData) > 0)
<!-- Summary Stats -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
    <div class="stat-card maranara-card">
        <div class="stat-icon"><i class="fas fa-money-bill-trend-up"></i></div>
        <div class="stat-value" style="font-size:20px;">Rp {{ number_format($reportData['total_revenue'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan</div>
    </div>
    <div class="stat-card salmon-card">
        <div class="stat-icon"><i class="fas fa-percent"></i></div>
        <div class="stat-value" style="font-size:20px;">Rp {{ number_format($reportData['total_tax'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pajak</div>
    </div>
    <div class="stat-card olive-card">
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
        <div class="stat-value">{{ $reportData['total_orders'] }}</div>
        <div class="stat-label">Total Order</div>
    </div>
    <div class="stat-card lime-card">
        <div class="stat-icon"><i class="fas fa-calculator"></i></div>
        <div class="stat-value" style="font-size:20px;">Rp {{ number_format($reportData['average_order'], 0, ',', '.') }}</div>
        <div class="stat-label">Rata-rata / Order</div>
    </div>
</div>

<!-- Export Buttons -->
<div class="card">
    <div class="card-title">
        <i class="fas fa-download" style="color:var(--olive);margin-right:8px"></i>Ekspor Laporan
    </div>
    <div style="display:flex;gap:10px;">
        <button wire:click="exportExcel" class="btn btn-success">
            <i class="fas fa-file-excel"></i> Export Excel
        </button>
        <button wire:click="exportPdf" class="btn btn-secondary">
            <i class="fas fa-file-pdf" style="color:var(--salmon);"></i> Export PDF
        </button>
    </div>
    <p style="font-size:12px;color:#9a7060;margin-top:10px;">
        Laporan akan diekspor sesuai periode yang dipilih.
    </p>
</div>
@else
<div class="card" style="text-align:center;padding:60px;">
    <i class="fas fa-file-invoice-dollar" style="font-size:52px;opacity:0.15;color:var(--maranara);margin-bottom:16px;"></i>
    <p style="font-size:16px;font-weight:600;color:#9a7060;">Belum ada laporan</p>
    <p style="font-size:13px;color:#b0a090;margin-top:4px;">Pilih periode dan klik Generate Laporan</p>
</div>
@endif

<style>
    .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
    .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
</style>
</div>
