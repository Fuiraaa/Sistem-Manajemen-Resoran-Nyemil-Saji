<div>
<div class="page-header">
    <h1>Buat Order Baru</h1>
    <p>Pilih meja, lalu tambahkan menu ke dalam order</p>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">
    <!-- Left: Table Picker + Menu -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <!-- Table Selector -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-chair" style="color:var(--maranara);margin-right:8px"></i>Pilih Meja
            </div>
            <select wire:model="selectedTable" class="form-input form-select" style="max-width:320px;">
                <option value="">— Pilih Meja —</option>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}">
                        Meja {{ $table->number }} ({{ $table->capacity }} org) — {{ $table->status }}
                    </option>
                @endforeach
            </select>
            @error('selectedTable') <div class="form-error" style="margin-top:6px;">{{ $message }}</div> @enderror
        </div>

        <!-- Menu Card -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-bowl-food" style="color:var(--maranara);margin-right:8px"></i>Pilih Menu
            </div>

            @php $grouped = $menus->groupBy('category.name'); @endphp

            <!-- Category Tabs -->
            @if($grouped->count() > 0)
            <div style="display:flex;gap:0;margin-bottom:16px;border-bottom:2px solid #f0e0d0;flex-wrap:wrap;">
                @foreach($grouped as $categoryName => $menuItems)
                    <button wire:click="$set('activeCategory', '{{ $categoryName }}')"
                            style="padding:8px 16px;font-size:12.5px;font-weight:600;border:none;cursor:pointer;background:none;color:{{ $activeCategory == $categoryName ? 'var(--maranara)' : '#9a7060' }};border-bottom:2px solid {{ $activeCategory == $categoryName ? 'var(--maranara)' : 'transparent' }};margin-bottom:-2px;transition:all 0.15s;white-space:nowrap;">
                        {{ $categoryName ?? 'Lainnya' }}
                        <span style="font-size:11px;margin-left:4px;opacity:0.6;">({{ $menuItems->count() }})</span>
                    </button>
                @endforeach
            </div>

            <!-- Active Category Menu Items -->
            @php $activeItems = $grouped->get($activeCategory, collect()); @endphp
            <div style="display:flex;flex-direction:column;gap:8px;">
                @forelse($activeItems as $menu)
                    <div wire:click="{{ $menu->stock > 0 ? 'addItem('.$menu->id.')' : '' }}"
                         style="display:flex;border-radius:11px;border:1.5px solid {{ $menu->stock > 0 ? '#e8d0c0' : '#f0e0d0' }};background:{{ $menu->stock > 0 ? 'white' : '#faf5f0' }};cursor:{{ $menu->stock > 0 ? 'pointer' : 'not-allowed' }};opacity:{{ $menu->stock > 0 ? '1' : '0.55' }};overflow:hidden;transition:all 0.15s;"
                         onmouseover="{{ $menu->stock > 0 ? "this.style.borderColor='var(--maranara)';this.style.boxShadow='0 2px 8px rgba(142,40,12,0.1)'" : '' }}"
                         onmouseout="{{ $menu->stock > 0 ? "this.style.borderColor='#e8d0c0';this.style.boxShadow='none'" : '' }}">
                        <!-- Image -->
                        <div style="width:90px;min-height:90px;flex-shrink:0;background:#f5ebe0;display:flex;align-items:center;justify-content:center;border-right:1px solid #f0e0d0;">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <i class="fas fa-image" style="font-size:22px;color:#d0b8a8;"></i>
                            @endif
                        </div>
                        <!-- Info -->
                        <div style="flex:1;padding:10px 14px;display:flex;flex-direction:column;justify-content:center;">
                            <div style="font-size:14px;font-weight:600;color:var(--olive-dark);margin-bottom:2px;">{{ $menu->name }}</div>
                            <div style="font-size:13px;font-weight:700;color:var(--maranara);font-family:'Roboto Mono',monospace;">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                            <div style="font-size:11px;margin-top:6px;">
                                @if($menu->stock > 0)
                                    <span style="color:var(--olive);"><i class="fas fa-box" style="font-size:9px;margin-right:3px;"></i>Stok: {{ $menu->stock }}</span>
                                    <span style="color:#9a7060;margin-left:10px;"><i class="fas fa-clock" style="font-size:9px;margin-right:3px;"></i>{{ $menu->cook_time }} mnt</span>
                                @else
                                    <span style="color:#dc2626;"><i class="fas fa-ban" style="font-size:9px;margin-right:3px;"></i>Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="text-align:center;padding:24px;color:#9a7060;">
                        <i class="fas fa-empty" style="font-size:20px;opacity:0.4;"></i>
                        <p style="font-size:13px;margin-top:6px;">Tidak ada menu di kategori ini.</p>
                    </div>
                @endforelse
            </div>
            @else
            <div style="text-align:center;padding:32px;color:#9a7060;">
                <i class="fas fa-bowl-food" style="font-size:32px;opacity:0.25;margin-bottom:8px;"></i>
                <p style="font-size:13px;">Belum ada menu tersedia.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Right: Order Summary -->
    <div class="card" style="position:sticky;top:80px;">
        <div class="card-title">
            <i class="fas fa-receipt" style="color:var(--maranara);margin-right:8px"></i>Ringkasan Order
        </div>

        @if(count($orderItems) > 0)
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px;">
                @foreach($orderItems as $index => $item)
                    <div style="display:flex;align-items:center;gap:8px;padding:10px 10px;background:#fdf5ed;border-radius:9px;border:1px solid #f0e0d0;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;color:var(--olive-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item['name'] }}</div>
                            <div style="font-size:11px;color:#9a7060;margin-top:2px;">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                        </div>
                        <div style="display:flex;align-items:center;gap:4px;">
                            <button wire:click="decrementItem({{ $index }})"
                                    style="width:26px;height:26px;border-radius:6px;border:1px solid #e0c8b8;background:white;color:var(--olive-dark);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;transition:all 0.15s;"
                                    onmouseover="this.style.borderColor='var(--salmon)';this.style.color='var(--salmon)'"
                                    onmouseout="this.style.borderColor='#e0c8b8';this.style.color='var(--olive-dark)'">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span style="min-width:24px;text-align:center;font-size:13px;font-weight:700;color:var(--maranara-dark);font-family:'Roboto Mono',monospace;">{{ $item['quantity'] }}</span>
                            <button wire:click="incrementItem({{ $index }})"
                                    style="width:26px;height:26px;border-radius:6px;border:1px solid #e0c8b8;background:white;color:var(--olive-dark);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;transition:all 0.15s;"
                                    onmouseover="this.style.borderColor='var(--maranara)';this.style.color='var(--maranara)'"
                                    onmouseout="this.style.borderColor='#e0c8b8';this.style.color='var(--olive-dark)'">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div style="font-size:13px;font-weight:700;color:var(--maranara);font-family:'Roboto Mono',monospace;white-space:nowrap;min-width:80px;text-align:right;">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </div>
                        <button wire:click="removeItem({{ $index }})"
                                style="width:24px;height:24px;border-radius:50%;background:rgba(220,50,50,0.1);border:none;color:#dc2626;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:10px;flex-shrink:0;">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </div>
                @endforeach
            </div>

            <hr class="divider">

            <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;color:#9a7060;">
                    <span>Subtotal (<span style="font-family:'Roboto Mono',monospace;">{{ collect($orderItems)->sum('quantity') }}</span> item)</span>
                    <span style="font-family:'Roboto Mono',monospace;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;color:#9a7060;">
                    <span>Pajak (10%)</span>
                    <span style="font-family:'Roboto Mono',monospace;">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;color:var(--maranara-dark);margin-top:4px;">
                    <span>Total</span>
                    <span style="font-family:'Roboto Mono',monospace;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <button wire:click="saveOrder" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                <i class="fas fa-paper-plane"></i> Kirim Order ke Dapur
            </button>
        @else
            <div style="text-align:center;padding:32px 16px;color:#9a7060;">
                <i class="fas fa-cart-shopping" style="font-size:36px;opacity:0.25;margin-bottom:12px;"></i>
                <p style="font-size:13px;">Belum ada item dipilih.</p>
                <p style="font-size:12px;margin-top:4px;">Klik menu di sebelah kiri untuk menambahkan.</p>
            </div>
        @endif
    </div>
</div>

<style>
    .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
    .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
    .form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%23746803' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:36px;}
    .form-error{color:#dc2626;font-size:11.5px;margin-top:3px;}
</style>
</div>
