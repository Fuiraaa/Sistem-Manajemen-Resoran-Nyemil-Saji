<div>
<div class="page-header">
    <h1>Grid Meja & Antrian</h1>
    <p>Pantau status meja dan kelola antrian pelanggan secara real-time</p>
</div>

<!-- Stat Summary -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;margin-bottom:24px;">
    <div class="stat-card lime-card">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value">{{ $tables->where('status','Tersedia')->count() }}</div>
        <div class="stat-label">Tersedia</div>
    </div>
    <div class="stat-card salmon-card">
        <div class="stat-icon"><i class="fas fa-user-clock"></i></div>
        <div class="stat-value">{{ $tables->where('status','Dipesan')->count() }}</div>
        <div class="stat-label">Dipesan</div>
    </div>
    <div class="stat-card maranara-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $tables->where('status','Ditempati')->count() }}</div>
        <div class="stat-label">Ditempati</div>
    </div>
    <div class="stat-card olive-card">
        <div class="stat-icon"><i class="fas fa-list-ol"></i></div>
        <div class="stat-value">{{ $queue->count() }}</div>
        <div class="stat-label">Antrian</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">
    <!-- Table Grid -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-table-cells" style="color:var(--maranara);margin-right:8px"></i>Status Meja
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:12px;">
            @forelse($tables as $table)
                <div class="table-card {{ $table->status == 'Tersedia' ? 'available' : ($table->status == 'Dipesan' ? 'reserved' : 'occupied') }}">
                    <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:#9a7060;margin-bottom:6px;">Meja</div>
                    <div class="table-num">{{ $table->number }}</div>
                    <div style="font-size:11.5px;color:#9a7060;margin:4px 0 8px;">{{ $table->capacity }} orang</div>
                    @if($table->status == 'Tersedia')
                        <span class="badge badge-available" style="font-size:10.5px;">Tersedia</span>
                    @elseif($table->status == 'Dipesan')
                        <span class="badge badge-reserved" style="font-size:10.5px;">Dipesan</span>
                    @else
                        <span class="badge badge-occupied" style="font-size:10.5px;">Ditempati</span>
                    @endif
                </div>
            @empty
                <div style="grid-column:1/-1;text-align:center;padding:40px;color:#9a7060;">
                    <i class="fas fa-chair" style="font-size:32px;opacity:0.3;margin-bottom:10px;"></i>
                    <p style="font-size:13px;">Belum ada data meja</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Queue Panel -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <!-- Add Queue Form -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-user-plus" style="color:var(--salmon);margin-right:8px"></i>Tambah Antrian
            </div>
            <form wire:submit.prevent="addToQueue">
                <div class="form-group">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" wire:model="customerName" class="form-input" placeholder="Nama pelanggan">
                    @error('customerName') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP</label>
                    <input type="text" wire:model="phone" class="form-input" placeholder="08xxxxxxxxxx">
                    @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label">Jumlah Orang</label>
                    <input type="number" wire:model="partySize" class="form-input" placeholder="Cth: 2" min="1">
                    @error('partySize') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">
                    <i class="fas fa-plus"></i> Masukkan ke Antrian
                </button>
            </form>
        </div>

        <!-- Queue List -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-list-ol" style="color:var(--olive);margin-right:8px"></i>
                Antrian Menunggu
                @if($queue->count() > 0)
                    <span class="badge badge-pending" style="margin-left:8px;font-size:11px;">{{ $queue->count() }}</span>
                @endif
            </div>
            @if($queue->count() > 0)
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @foreach($queue as $q)
                        <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#fdf5ed;border-radius:10px;border:1px solid #f0e0d0;">
                            <div style="width:32px;height:32px;background:var(--maranara);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--parmesan);font-size:13px;font-weight:700;flex-shrink:0;">
                                {{ $q->position }}
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:13px;font-weight:600;color:var(--olive-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $q->customer_name }}</div>
                                <div style="font-size:11.5px;color:#9a7060;">{{ $q->party_size }} orang · {{ $q->phone }}</div>
                            </div>
                            <button wire:click="assignTable({{ $q->id }})" class="btn btn-success btn-sm">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align:center;padding:24px;color:#9a7060;">
                    <i class="fas fa-clock" style="font-size:28px;opacity:0.3;margin-bottom:8px;"></i>
                    <p style="font-size:13px;">Tidak ada antrian</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .form-group{margin-bottom:12px;}
    .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:5px;}
    .form-input{width:100%;padding:9px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
</style>
</div>