<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Tambah Data Blok') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Tambahkan blok baru pada salah satu kebun yang Anda miliki.</p>
            </div>
            <a href="{{ route('blok.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-3xl mx-auto">
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] p-6">
            <form action="{{ route('blok.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Pilih Kebun <span class="text-red-500">*</span></label>
                    <select name="id_kebun" class="form-select w-full" required>
                        <option value="">-- Pilih Kebun --</option>
                        @foreach($kebuns as $kebun)
                            <option value="{{ $kebun->id_kebun }}" {{ old('id_kebun') == $kebun->id_kebun ? 'selected' : '' }}>{{ $kebun->nama_kebun }}</option>
                        @endforeach
                    </select>
                    @error('id_kebun') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Kode Blok <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_blok" class="form-input w-full" required value="{{ old('kode_blok') }}" placeholder="Contoh: A-01">
                    @error('kode_blok') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Nama Blok</label>
                    <input type="text" name="nama_blok" class="form-input w-full" value="{{ old('nama_blok') }}" placeholder="Contoh: Blok Utara">
                    @error('nama_blok') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Luas (Hektare)</label>
                    <input type="number" step="0.01" name="luas_hektare" class="form-input w-full" value="{{ old('luas_hektare') }}" placeholder="Contoh: 12.50">
                    @error('luas_hektare') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-[var(--card-border)]">
                    <a href="{{ route('blok.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">Batal</a>
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
