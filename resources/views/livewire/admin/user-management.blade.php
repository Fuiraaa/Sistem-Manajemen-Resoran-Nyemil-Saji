<div>
    <div class="page-header">
        <h1>Manajemen Pengguna</h1>
        <p>Kelola akun Kasir dan Koki tanpa fitur register publik</p>
    </div>

    <div style="display:flex;gap:24px;flex-wrap:wrap;">
        <!-- Form Section -->
        <div class="card" style="flex:1;min-width:300px;align-self:flex-start;">
            <div class="card-title">{{ $editingUserId ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</div>
            <form wire:submit.prevent="saveUser">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" wire:model="name" class="form-input" placeholder="Masukkan nama...">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="margin-top:14px;">
                    <label class="form-label">Email</label>
                    <input type="email" wire:model="email" class="form-input" placeholder="nama@nyemilsaji.com">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="margin-top:14px;">
                    <label class="form-label">Password</label>
                    <input type="password" wire:model="password" class="form-input" placeholder="{{ $editingUserId ? 'Kosongkan jika tidak ingin diubah' : 'Minimal 8 karakter' }}">
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="margin-top:14px;">
                    <label class="form-label">Role Akses</label>
                    <select wire:model="role" class="form-input form-select">
                        <option value="kasir">Kasir</option>
                        <option value="koki">Koki</option>
                        <option value="admin">Admin</option>
                    </select>
                    @error('role') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="margin-top:14px;margin-bottom:20px;">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" wire:model="phone" class="form-input" placeholder="0812...">
                    @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    @if($editingUserId)
                        <button type="button" wire:click="resetForm" class="btn btn-secondary">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="card" style="flex:2;min-width:500px;overflow-x:auto;">
            <div class="card-title">Daftar Pengguna Aktif</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td style="font-weight:600;">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge badge-occupied">Admin</span>
                                @elseif($user->role == 'kasir')
                                    <span class="badge badge-reserved">Kasir</span>
                                @else
                                    <span class="badge badge-available">Koki</span>
                                @endif
                            </td>
                            <td style="font-family:'Roboto Mono',monospace;">{{ $user->phone ?? '-' }}</td>
                            <td>
                                <button wire:click="editUser({{ $user->id }})" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button wire:click="deleteUser({{ $user->id }})" class="btn btn-sm btn-danger" onclick="confirm('Yakin ingin menghapus pengguna ini?') || event.stopImmediatePropagation()">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    @if($users->count() == 0)
                        <tr>
                            <td colspan="5" style="text-align:center;padding:24px;color:#9a7060;">Belum ada pengguna lain yang terdaftar.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .form-error { color:#dc2626; font-size:11.5px; margin-top:4px; }
    </style>
</div>
