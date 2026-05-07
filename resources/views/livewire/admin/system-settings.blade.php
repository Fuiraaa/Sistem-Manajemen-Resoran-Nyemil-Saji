<div>
<div class="page-header">
    <h1>Pengaturan Sistem</h1>
    <p>Konfigurasi operasional, pajak, dan profil restoran</p>
</div>

<form wire:submit.prevent="saveSettings">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <!-- Profil Restoran -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-store" style="color:var(--maranara);margin-right:8px"></i>Profil Restoran
            </div>
            <div class="form-group">
                <label class="form-label">Nama Restoran</label>
                <input type="text" wire:model="restaurantName" class="form-input" placeholder="Nyemil Saji">
                @error('restaurantName') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea wire:model="restaurantAddress" rows="3" class="form-input" placeholder="Jl. ..."></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="text" wire:model="restaurantPhone" class="form-input" placeholder="08xxxxxxxxxx">
            </div>
        </div>

        <!-- Pajak & Jam -->
        <div style="display:flex;flex-direction:column;gap:20px;">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-percent" style="color:var(--salmon);margin-right:8px"></i>Pajak & Pembayaran
                </div>
                <div class="form-group">
                    <label class="form-label">Persentase Pajak (%)</label>
                    <input type="number" wire:model="taxPercentage" step="0.1" class="form-input" placeholder="10">
                    @error('taxPercentage') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Metode Pembayaran Aktif</label>
                    <div style="display:flex;flex-direction:column;gap:8px;margin-top:4px;">
                        @foreach(['Tunai', 'QRIS', 'Kartu'] as $method)
                            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;padding:10px 12px;background:#fdf5ed;border-radius:9px;border:1.5px solid #f0e0d0;transition:border-color 0.15s;">
                                <input type="checkbox" wire:model="paymentMethods" value="{{ $method }}"
                                       style="width:16px;height:16px;accent-color:var(--maranara);cursor:pointer;">
                                <span style="font-size:13.5px;font-weight:500;color:var(--olive-dark);">{{ $method }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-clock" style="color:var(--olive);margin-right:8px"></i>Jam Operasional
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Jam Buka</label>
                        <input type="time" wire:model="openTime" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Tutup</label>
                        <input type="time" wire:model="closeTime" class="form-input">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-triangle-exclamation" style="color:var(--lime);margin-right:8px"></i>Alert Stok Rendah
                </div>
                <div class="form-group">
                    <label class="form-label">Batas Minimum Stok</label>
                    <input type="number" wire:model="lowStockThreshold" class="form-input" placeholder="10">
                    <p style="font-size:12px;color:#9a7060;margin-top:6px;">Notifikasi muncul jika stok ≤ nilai ini</p>
                    @error('lowStockThreshold') <div class="form-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:20px;padding-top:20px;border-top:1px solid #f0e0d0;">
        <button type="submit" class="btn btn-primary" style="padding:12px 28px;font-size:15px;">
            <i class="fas fa-floppy-disk"></i> Simpan Pengaturan
        </button>
    </div>
</form>

<style>
    .form-group{margin-bottom:14px;}
    .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
    .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
    textarea.form-input{resize:vertical;}
</style>
</div>
