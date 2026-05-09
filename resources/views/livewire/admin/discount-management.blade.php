<div>
<div class="page-header">
    <h1>Promo & Diskon</h1>
    <p>Kelola promo dan diskon untuk item menu</p>
</div>

@if(session('message'))
    <div style="padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;color:#15803d;font-size:13px;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
        <i class="fas fa-circle-check"></i> {{ session('message') }}
    </div>
@endif

<!-- Form -->
@if($showForm)
<div class="card" style="margin-bottom:20px;border-left:4px solid var(--maranara);">
    <div class="card-title">
        <i class="fas fa-tag" style="color:var(--maranara);margin-right:8px"></i>
        {{ $editingId ? 'Edit Diskon' : 'Buat Diskon Baru' }}
    </div>
    <form wire:submit.prevent="save">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div style="grid-column:1/-1;">
                <label class="form-label">Nama Diskon</label>
                <input type="text" wire:model="name" class="form-input" placeholder="Contoh: Diskon Akhir Pekan 10%">
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="form-label">Tipe</label>
                <select wire:model="type" wire:change="onTypeChange" class="form-input">
                    <option value="percent">Persentase (%)</option>
                    <option value="fixed">Nominal (Rp)</option>
                </select>
                @error('type') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="form-label">
                    <i class="fas fa-{{ $type === 'percent' ? 'percent' : 'coins' }}" style="margin-right:4px;"></i>
                    {{ $type === 'percent' ? 'Persentase' : 'Nominal (Rp)' }}
                </label>
                <div style="position:relative;">
                    @if($type === 'fixed')
                        <span style="position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:13px;font-weight:700;color:#9a7060;font-family:'Roboto Mono',monospace;">Rp</span>
                    @endif
                    <input type="number" wire:model="value" class="form-input"
                           step="{{ $type === 'percent' ? '0.01' : '1' }}"
                           min="0" max="{{ $type === 'percent' ? '100' : '' }}"
                           placeholder="{{ $type === 'percent' ? '10' : '15000' }}"
                           style="{{ $type === 'fixed' ? 'padding-left:36px;' : '' }}">
                </div>
                @error('value') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" wire:model="start_date" class="form-input">
                @error('start_date') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" wire:model="end_date" class="form-input">
                @error('end_date') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div style="grid-column:1/-1;">
                <label class="form-label">Berlaku untuk Menu</label>
                <div style="padding:8px;background:#fdf5ed;border-radius:8px;border:1px solid #f0e0d0;">
                    <label style="display:flex;align-items:center;gap:8px;padding:6px 10px;cursor:pointer;border-radius:6px;background:rgba(142,40,12,0.06);margin-bottom:6px;">
                        <input type="checkbox" wire:click="toggleSelectAll"
                               {{ count($selectedMenus) === count($menus) ? 'checked' : '' }}
                               style="accent-color:var(--maranara);width:16px;height:16px;">
                        <span style="font-size:13px;font-weight:700;color:var(--maranara);">Pilih Semua Menu</span>
                    </label>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:6px;max-height:160px;overflow-y:auto;">
                    @forelse($menus as $menu)
                        <label style="display:flex;align-items:center;gap:8px;padding:6px 10px;cursor:pointer;border-radius:6px;{{ in_array((string)$menu->id, $selectedMenus) ? 'background:rgba(142,40,12,0.08);' : '' }}">
                            <input type="checkbox" wire:model="selectedMenus" value="{{ $menu->id }}"
                                   style="accent-color:var(--maranara);width:16px;height:16px;">
                            <span style="font-size:13px;color:var(--olive-dark);">{{ $menu->name }}</span>
                            <span style="font-size:11px;color:#9a7060;margin-left:auto;">Stok: {{ $menu->stock }}</span>
                        </label>
                    @empty
                        <span style="color:#9a7060;font-size:13px;padding:12px;">Belum ada menu. Buat menu terlebih dahulu.</span>
                    @endforelse
                    </div>
                </div>
                @error('selectedMenus') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div style="grid-column:1/-1;display:flex;gap:10px;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" wire:model="is_active"
                           style="accent-color:var(--maranara);width:16px;height:16px;">
                    <span style="font-size:13px;color:var(--olive-dark);">Aktifkan diskon segera</span>
                </label>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:16px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-floppy-disk"></i> {{ $editingId ? 'Simpan Perubahan' : 'Buat Diskon' }}
            </button>
            <button type="button" wire:click="cancel" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </button>
        </div>
    </form>
</div>
@endif

<!-- List -->
<div class="card">
    <div class="card-title" style="display:flex;justify-content:space-between;align-items:center;">
        <span><i class="fas fa-list" style="color:var(--maranara);margin-right:8px"></i>Daftar Diskon</span>
        <button wire:click="create" class="btn btn-primary" style="padding:8px 16px;font-size:12.5px;">
            <i class="fas fa-plus"></i> Buat Diskon Baru
        </button>
    </div>

    @if(count($discounts) > 0)
        <div style="display:grid;grid-template-columns:1fr;gap:12px;">
            @foreach($discounts as $discount)
                @php
                    $isExpired = now()->endOfDay()->gt($discount->end_date);
                    $isOngoing = now()->between($discount->start_date, $discount->end_date);
                @endphp
                <div style="display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:10px;border:1.5px solid {{ $discount->is_active ? '#e0d0c0' : '#f0e0d0' }};background:{{ $discount->is_active ? 'white' : '#f9f5f0' }};">
                    <div style="width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;
                        background:{{ $discount->is_active ? ($isExpired ? '#fff3e0' : 'rgba(142,40,12,0.1)') : '#f0e8e0' }};
                        color:{{ $discount->is_active ? ($isExpired ? '#e65100' : 'var(--maranara)') : '#b0a090' }};">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:2px;">
                            <span style="font-size:14px;font-weight:700;color:var(--olive-dark);">{{ $discount->name }}</span>
                            <span class="badge {{ $discount->is_active ? 'badge-available' : 'badge-pending' }}"
                                  style="font-size:10px;">
                                {{ $discount->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if($isExpired)
                                <span class="badge badge-pending" style="font-size:10px;">Kadaluarsa</span>
                            @endif
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:4px 12px;font-size:12px;color:#9a7060;">
                            <span>{{ $discount->type === 'percent' ? $discount->value.'%' : 'Rp '.number_format($discount->value,0,',','.') }}</span>
                            <span>{{ $discount->start_date->format('d M Y') }} — {{ $discount->end_date->format('d M Y') }}</span>
                            <span>{{ $discount->menus->count() }} menu</span>
                        </div>
                    </div>
                    <div style="display:flex;gap:6px;flex-shrink:0;">
                        <button wire:click="toggleActive({{ $discount->id }})"
                                class="btn btn-sm" style="padding:6px 12px;font-size:11.5px;
                                background:{{ $discount->is_active ? '#fff3e0' : '#f0fdf4' }};
                                color:{{ $discount->is_active ? '#e65100' : '#15803d' }};
                                border-color:{{ $discount->is_active ? '#ffcc80' : '#bbf7d0' }};">
                            <i class="fas {{ $discount->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                            {{ $discount->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                        <button wire:click="edit({{ $discount->id }})" class="btn btn-secondary btn-sm" style="padding:6px 10px;font-size:11.5px;">
                            <i class="fas fa-pen"></i>
                        </button>
                        <button wire:click="delete({{ $discount->id }})"
                                wire:confirm="Hapus diskon ini?"
                                class="btn btn-sm" style="padding:6px 10px;font-size:11.5px;background:#fce4e4;color:#dc2626;border-color:#f5c6c6;">
                            <i class="fas fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align:center;padding:48px;color:#9a7060;">
            <i class="fas fa-tags" style="font-size:40px;opacity:0.25;margin-bottom:12px;"></i>
            <p style="font-size:13.5px;">Belum ada diskon. Klik "Buat Diskon Baru" untuk mulai.</p>
        </div>
    @endif
</div>

<style>
    .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
    .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
    .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600;}
    .badge-available{background:#f0fdf4;color:#15803d;}
    .badge-pending{background:#fef3c7;color:#92400e;}
    .btn-sm{display:inline-flex;align-items:center;gap:5px;border-radius:7px;border:1px solid #e0d0c0;font-weight:600;cursor:pointer;transition:all 0.15s;}
    .btn-sm:hover{filter:brightness(0.95);}
</style>
</div>
