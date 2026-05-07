<x-guest-layout>
    <div class="auth-form-box">
        <div class="form-title">Buat Akun Baru</div>
        <div class="form-subtitle">Daftarkan staff ke sistem Nyemil Saji</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" class="form-input"
                       value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Masukkan nama lengkap">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">E-mail</label>
                <input id="email" type="email" name="email" class="form-input"
                       value="{{ old('email') }}" required autocomplete="username"
                       placeholder="nama@email.com">
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">No. HP</label>
                <input id="phone" type="text" name="phone" class="form-input"
                       value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx">
                @error('phone')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Role / Jabatan</label>
                <select id="role" name="role" class="form-input form-select">
                    <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="koki" {{ old('role') === 'koki' ? 'selected' : '' }}>Koki</option>
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        @endif
                    @endauth
                </select>
                @error('role')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-input"
                           required autocomplete="new-password" placeholder="••••••••">
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-input"
                           required autocomplete="new-password" placeholder="••••••••">
                    @error('password_confirmation')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus" style="margin-right:8px"></i> Daftar Sekarang
            </button>

            <div class="auth-divider">atau</div>

            <div style="text-align:center; font-size:13.5px; color:#9a7060;">
                Sudah punya akun? <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
            </div>
        </form>
    </div>
</x-guest-layout>