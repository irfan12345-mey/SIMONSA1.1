<x-authentication-layout>
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 style="color: white; font-size: 1.5rem; font-weight: 700; margin: 0 0 0.5rem 0;">Buat Password Baru</h1>
        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Untuk akun: <strong class="text-white">{{ $username }}</strong></p>
    </div>

    @if (session('status'))
        <div style="margin-bottom: 1rem; font-size: 0.875rem; color: #34d399; text-align: center; background-color: rgba(6, 78, 59, 0.3); padding: 0.5rem; border-radius: 0.5rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf
        <!-- Kirim username secara tersembunyi -->
        <input type="hidden" name="username" value="{{ $username }}">

        <!-- Password Baru -->
        <div>
            <label style="display: block; font-size: 0.875rem; color: #d1d5db; margin-bottom: 0.4rem;">Password Baru</label>
            <input type="password" name="password" required placeholder="Minimal 8 karakter"
                   style="display: block; width: 100%; padding: 0.85rem 1rem; background-color: #05100a !important; border: 1px solid #1f3d2c; border-radius: 0.75rem; color: white !important; font-size: 0.875rem; box-sizing: border-box; outline: none;" />
            @error('password')
                <div style="font-size: 0.75rem; margin-top: 0.25rem; color: #f87171;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Konfirmasi Password Baru -->
        <div>
            <label style="display: block; font-size: 0.875rem; color: #d1d5db; margin-bottom: 0.4rem;">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" required placeholder="Ketik ulang password"
                   style="display: block; width: 100%; padding: 0.85rem 1rem; background-color: #05100a !important; border: 1px solid #1f3d2c; border-radius: 0.75rem; color: white !important; font-size: 0.875rem; box-sizing: border-box; outline: none;" />
        </div>

        <!-- Tombol Simpan -->
        <div style="padding-top: 0.5rem;">
            <button type="submit" style="width: 100%; padding: 0.85rem 1rem; background-color: #10b981; color: #05100a; font-weight: 700; border-radius: 0.75rem; border: none; cursor: pointer; font-size: 1rem;">
                Simpan & Ubah Password
            </button>
        </div>
    </form>
</x-authentication-layout>