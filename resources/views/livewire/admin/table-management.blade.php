<div>
<div class="page-header">
    <h1>Manajemen Meja</h1>
    <p>Kelola konfigurasi dan status meja restoran</p>
</div>

<div style="display:grid; grid-template-columns:320px 1fr; gap:20px; align-items:start;">
    <!-- Form Panel -->
    <div class="card" style="position:sticky;top:80px;">
        <div class="card-title">
            <i class="fas fa-{{ $editingTableId ? 'pen-to-square' : 'plus-circle' }}" style="color:var(--maranara);margin-right:8px"></i>
            {{ $editingTableId ? 'Edit Meja' : 'Tambah Meja Baru' }}
        </div>

        <form wire:submit.prevent="saveTable">
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Nomor Meja</label>
                <input type="number" wire:model="number" class="form-input" placeholder="Cth: 5">
                @error('number') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Kapasitas (Orang)</label>
                <input type="number" wire:model="capacity" class="form-input" placeholder="Cth: 4">
                @error('capacity') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-label">Status</label>
                <select wire:model="status" class="form-input form-select">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Dipesan">Dipesan</option>
                    <option value="Ditempati">Ditempati</option>
                </select>
            </div>

            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">
                    <i class="fas fa-{{ $editingTableId ? 'floppy-disk' : 'plus' }}"></i>
                    {{ $editingTableId ? 'Update' : 'Simpan' }}
                </button>
                @if($editingTableId)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary">
                        <i class="fas fa-xmark"></i> Batal
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Tables Grid -->
    <div>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
            <span style="font-size:14px;font-weight:700;color:var(--maranara-dark);">
                <i class="fas fa-table-cells" style="margin-right:6px;color:var(--maranara);"></i>
                Daftar Meja ({{ count($tables) }})
            </span>
            <div style="margin-left:auto;display:flex;gap:8px;">
                <span class="badge badge-available"><i class="fas fa-circle" style="font-size:8px"></i> Tersedia</span>
                <span class="badge badge-reserved"><i class="fas fa-circle" style="font-size:8px"></i> Dipesan</span>
                <span class="badge badge-occupied"><i class="fas fa-circle" style="font-size:8px"></i> Ditempati</span>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); gap:12px;">
            @forelse($tables as $table)
                <div class="table-card {{ $table->status == 'Tersedia' ? 'available' : ($table->status == 'Dipesan' ? 'reserved' : 'occupied') }}">
                    <div class="table-num">{{ $table->number }}</div>
                    <div style="font-size:11.5px;color:#9a7060;margin:4px 0;">{{ $table->capacity }} orang</div>
                    <div style="margin-bottom:12px;">
                        @if($table->status == 'Tersedia')
                            <span class="badge badge-available" style="font-size:10.5px;">Tersedia</span>
                        @elseif($table->status == 'Dipesan')
                            <span class="badge badge-reserved" style="font-size:10.5px;">Dipesan</span>
                        @else
                            <span class="badge badge-occupied" style="font-size:10.5px;">Ditempati</span>
                        @endif
                    </div>
                    <div style="display:flex;gap:6px;justify-content:center;">
                        <button wire:click="editTable({{ $table->id }})" class="btn btn-secondary btn-sm">
                            <i class="fas fa-pen"></i>
                        </button>
                        <button wire:click="deleteTable({{ $table->id }})" class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus meja ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div style="grid-column:1/-1;text-align:center;padding:40px;color:#9a7060;">
                    <i class="fas fa-chair" style="font-size:36px;margin-bottom:12px;opacity:0.3;"></i>
                    <p>Belum ada meja. Tambahkan meja baru.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .form-group { margin-bottom:14px; }
    .form-label {
        display:block; font-size:11.5px; font-weight:700; text-transform:uppercase;
        letter-spacing:0.5px; color:var(--olive-dark); margin-bottom:6px;
    }
    .form-input {
        width:100%; padding:10px 13px; border-radius:9px; border:1.5px solid #e8d0c0;
        font-size:13.5px; font-family:'Inter',sans-serif; background:white;
        color:var(--olive-dark); outline:none; transition:border-color 0.2s,box-shadow 0.2s;
    }
    .form-input:focus { border-color:var(--maranara); box-shadow:0 0 0 3px rgba(142,40,12,0.12); }
    .form-select {
        appearance:none;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%23746803' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat:no-repeat; background-position:right 12px center; padding-right:36px;
    }
    .form-error { color:#dc2626; font-size:11.5px; margin-top:4px; }
</style>
</div>