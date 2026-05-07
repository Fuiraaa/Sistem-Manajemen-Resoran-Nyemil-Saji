<x-guest-layout>
    <div class="auth-form-box">
        <div class="form-title">Selamat Datang</div>
        <div class="form-subtitle">Masuk ke sistem Nyemil Saji</div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">E-mail</label>
                <input id="email" type="email" name="email" class="form-input"
                       value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="nama@email.com">
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-input"
                       required autocomplete="current-password" placeholder="••••••••">
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-right-to-bracket" style="margin-right:8px"></i> Masuk ke Sistem
            </button>


        </form>
    </div>
</x-guest-layout>