<div>
    <div class="page-header">
        <h1>Manajemen Menu & Stok</h1>
        <p>Kelola kategori, item menu, stok, dan konfigurasi KDS</p>
    </div>

    @if(session('message'))
        <div class="alert alert-success">
            <i class="fas fa-circle-check"></i> {{ session('message') }}
        </div>
    @endif

    <!-- Tabs -->
    <div style="display:flex;gap:0;margin-bottom:24px;border-bottom:2px solid #f0e0d0;">
        <button wire:click="$set('activeTab', 'menus')"
                style="padding:10px 20px;font-size:13.5px;font-weight:600;border:none;cursor:pointer;background:none;color:{{ $activeTab == 'menus' ? 'var(--maranara)' : '#9a7060' }};border-bottom:2px solid {{ $activeTab == 'menus' ? 'var(--maranara)' : 'transparent' }};margin-bottom:-2px;transition:all 0.15s;">
            <i class="fas fa-bowl-food"></i> Menu & Kategori
        </button>
        <button wire:click="$set('activeTab', 'stock')"
                style="padding:10px 20px;font-size:13.5px;font-weight:600;border:none;cursor:pointer;background:none;color:{{ $activeTab == 'stock' ? 'var(--maranara)' : '#9a7060' }};border-bottom:2px solid {{ $activeTab == 'stock' ? 'var(--maranara)' : 'transparent' }};margin-bottom:-2px;transition:all 0.15s;">
            <i class="fas fa-boxes-stacked"></i> Stok & Penyesuaian
        </button>
    </div>

    @if($activeTab == 'menus')
    <!-- ===== MENU & KATEGORI TAB ===== -->
    <div style="display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start;">
        <!-- Category Panel -->
        <div class="card" style="position:sticky;top:80px;">
            <div class="card-title">
                <i class="fas fa-tag" style="color:var(--salmon);margin-right:8px"></i>
                {{ $categoryId ? 'Edit Kategori' : 'Kategori Baru' }}
            </div>
            <form wire:submit.prevent="saveCategory">
                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" wire:model="categoryName" class="form-input" placeholder="Cth: Makanan Utama">
                    @error('categoryName') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <textarea wire:model="categoryDescription" class="form-input" rows="2" placeholder="Deskripsi kategori..."></textarea>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                        <i class="fas fa-save"></i> {{ $categoryId ? 'Update' : 'Simpan' }}
                    </button>
                    @if($categoryId)
                        <button type="button" wire:click="resetCategoryForm" class="btn btn-secondary">Batal</button>
                    @endif
                </div>
            </form>

            <hr style="border:none;border-top:1px solid #f0e0d0;margin:20px 0;">

            <div style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:10px;">Daftar Kategori</div>
            <div style="display:flex;flex-direction:column;gap:4px;">
                @foreach($categories as $cat)
                    <div style="display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;background:#fdf5ed;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;color:var(--olive-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $cat->name }}</div>
                            <div style="font-size:11px;color:#9a7060;">{{ $cat->menus->count() }} menu</div>
                        </div>
                        <button wire:click="editCategory({{ $cat->id }})" class="btn btn-secondary btn-sm" style="padding:4px 8px;">
                            <i class="fas fa-pen" style="font-size:11px;"></i>
                        </button>
                        <button wire:click="deleteCategory({{ $cat->id }})" class="btn btn-danger btn-sm" style="padding:4px 8px;"
                                onclick="return confirm('Hapus kategori {{ $cat->name }}? Semua menu akan ikut terhapus.') || event.stopImmediatePropagation()">
                            <i class="fas fa-trash" style="font-size:11px;"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Menu Panel -->
        <div>
            <!-- Menu Form -->
            <div class="card" style="margin-bottom:20px;">
                <div class="card-title">
                    <i class="fas fa-{{ $menuId ? 'pen-to-square' : 'plus-circle' }}" style="color:var(--maranara);margin-right:8px"></i>
                    {{ $menuId ? 'Edit Menu' : 'Tambah Menu Baru' }}
                </div>
                <form wire:submit.prevent="saveMenu">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div>
                            <div class="form-group">
                                <label class="form-label">Nama Menu</label>
                                <input type="text" wire:model="menuName" class="form-input" placeholder="Cth: Nasi Goreng">
                                @error('menuName') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kategori</label>
                                <select wire:model="menuCategoryId" class="form-input form-select">
                                    <option value="">— Pilih Kategori —</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('menuCategoryId') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Harga Jual (Rp)</label>
                                    <input type="number" wire:model="menuPrice" class="form-input" placeholder="25000">
                                    @error('menuPrice') <div class="form-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Stok Awal</label>
                                    <input type="number" wire:model="menuStock" class="form-input" placeholder="10">
                                    @error('menuStock') <div class="form-error">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label class="form-label">Waktu Memasak (menit)</label>
                                <input type="number" wire:model="menuCookTime" class="form-input" placeholder="15">
                                <div style="font-size:11px;color:#9a7060;margin-top:4px;">Digunakan sebagai timer default di KDS</div>
                                @error('menuCookTime') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Foto Menu</label>
                                <input type="file" wire:model="menuImage" accept="image/*" class="form-input" style="padding:8px;">
                                @if($existingImage && !$menuImage)
                                    <div style="margin-top:6px;">
                                        <img src="{{ asset('storage/' . $existingImage) }}" style="width:60px;height:60px;object-fit:cover;border-radius:8px;border:1px solid #f0e0d0;">
                                    </div>
                                @endif
                                @error('menuImage') <div class="form-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Deskripsi</label>
                                <textarea wire:model="menuDescription" class="form-input" rows="2" placeholder="Deskripsi menu..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px;margin-top:4px;">
                        <button type="submit" class="btn btn-primary" style="padding:10px 24px;">
                            <i class="fas fa-save"></i> {{ $menuId ? 'Update Menu' : 'Simpan Menu' }}
                        </button>
                        @if($menuId)
                            <button type="button" wire:click="resetMenuForm" class="btn btn-secondary">Batal</button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Menu Grid -->
            @foreach($categories as $cat)
                @if($cat->menus->count() > 0)
                <div style="margin-bottom:24px;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                        <h2 style="font-size:15px;font-weight:700;color:var(--olive-dark);margin:0;">{{ $cat->name }}</h2>
                        <span style="font-size:12px;color:#9a7060;background:#f5ebe0;padding:2px 10px;border-radius:12px;">{{ $cat->menus->count() }} item</span>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
                        @foreach($cat->menus as $menu)
                            <div style="background:white;border-radius:12px;border:1px solid #f0e0d0;overflow:hidden;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(142,40,12,0.1)'" onmouseout="this.style.boxShadow='none'">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" style="width:100%;height:120px;object-fit:cover;border-bottom:1px solid #f0e0d0;">
                                @else
                                    <div style="width:100%;height:120px;background:#f5ebe0;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #f0e0d0;">
                                        <i class="fas fa-image" style="font-size:28px;color:#d0b8a8;"></i>
                                    </div>
                                @endif
                                <div style="padding:12px;">
                                    <div style="font-size:13.5px;font-weight:600;color:var(--olive-dark);margin-bottom:3px;">{{ $menu->name }}</div>
                                    <div style="font-size:13px;font-weight:700;color:var(--maranara);font-family:'Roboto Mono',monospace;margin-bottom:6px;">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </div>
                                    <div style="display:flex;gap:8px;font-size:11px;color:#9a7060;margin-bottom:10px;">
                                        <span><i class="fas fa-box"></i> Stok: {{ $menu->stock }}</span>
                                        <span><i class="fas fa-clock"></i> {{ $menu->cook_time }} mnt</span>
                                    </div>
                                    <div style="display:flex;gap:6px;">
                                        <button wire:click="editMenu({{ $menu->id }})" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;font-size:11px;">
                                            <i class="fas fa-pen"></i> Edit
                                        </button>
                                        <button wire:click="deleteMenu({{ $menu->id }})" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;font-size:11px;"
                                                onclick="return confirm('Hapus menu {{ $menu->name }}?') || event.stopImmediatePropagation()">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
            @if($menus->count() == 0)
                <div class="card" style="text-align:center;padding:60px;">
                    <i class="fas fa-bowl-food" style="font-size:48px;opacity:0.15;color:var(--maranara);margin-bottom:12px;"></i>
                    <p style="font-size:15px;font-weight:600;color:#9a7060;">Belum ada menu</p>
                    <p style="font-size:13px;color:#b0a090;margin-top:4px;">Tambahkan kategori dan menu untuk memulai</p>
                </div>
            @endif
        </div>
    </div>
    @endif

    @if($activeTab == 'stock')
    <!-- ===== STOK & PENYESUAIAN TAB ===== -->
    <div style="display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start;">
        <!-- Adjustment Form -->
        <div class="card" style="position:sticky;top:80px;">
            <div class="card-title">
                <i class="fas fa-pen-to-square" style="color:var(--maranara);margin-right:8px"></i>
                Penyesuaian Stok Manual
            </div>
            <form wire:submit.prevent="saveAdjustment">
                <div class="form-group">
                    <label class="form-label">Pilih Menu</label>
                    <select wire:model="adjustMenuId" class="form-input form-select">
                        <option value="">— Pilih Menu —</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}">
                                {{ $menu->name }} (Stok: {{ $menu->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('adjustMenuId') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div class="form-group">
                        <label class="form-label">Tipe</label>
                        <select wire:model="adjustType" class="form-input form-select">
                            <option value="out">Stok Keluar</option>
                            <option value="in">Stok Masuk</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jumlah</label>
                        <input type="number" wire:model="adjustQuantity" class="form-input" placeholder="1" min="1">
                        @error('adjustQuantity') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Alasan Penyesuaian</label>
                    <textarea wire:model="adjustReason" class="form-input" rows="3" placeholder="Cth: Stok rusak, selisih fisik, expired..."></textarea>
                    @error('adjustReason') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <i class="fas fa-floppy-disk"></i> Catat Penyesuaian
                </button>
            </form>
        </div>

        <!-- Adjustment History -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-clock-rotate-left" style="color:var(--olive);margin-right:8px"></i>
                Riwayat Penyesuaian Stok
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Menu</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Alasan</th>
                            <th>Dilakukan Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adjustments as $adj)
                            <tr>
                                <td style="font-family:'Roboto Mono',monospace;font-size:12px;white-space:nowrap;">{{ $adj->created_at->format('d/m/y H:i') }}</td>
                                <td style="font-weight:600;">{{ $adj->menu->name ?? '—' }}</td>
                                <td>
                                    @if($adj->type == 'in')
                                        <span class="badge badge-available"><i class="fas fa-arrow-up"></i> Masuk</span>
                                    @else
                                        <span class="badge badge-occupied"><i class="fas fa-arrow-down"></i> Keluar</span>
                                    @endif
                                </td>
                                <td style="font-family:'Roboto Mono',monospace;font-weight:600;">{{ $adj->quantity }}</td>
                                <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $adj->reason }}</td>
                                <td>{{ $adj->adjuster->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:32px;color:#9a7060;">Belum ada penyesuaian stok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <style>
        .form-group{margin-bottom:14px;}
        .form-label{display:block;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--olive-dark);margin-bottom:6px;}
        .form-input{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid #e8d0c0;font-size:13.5px;font-family:'Inter',sans-serif;background:white;color:var(--olive-dark);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
        .form-input:focus{border-color:var(--maranara);box-shadow:0 0 0 3px rgba(142,40,12,0.12);}
        .form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%23746803' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:36px;}
        .form-error{color:#dc2626;font-size:11.5px;margin-top:4px;}
    </style>
</div>
