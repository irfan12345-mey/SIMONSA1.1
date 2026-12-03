<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Tambah Data Kebun') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Tambahkan unit kebun kelapa sawit baru ke daftar Anda.</p>
            </div>
            <a href="{{ route('kebun.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-3xl mx-auto">
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] p-6">
            <form action="{{ route('kebun.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Nama Kebun <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_kebun" class="form-input w-full" required value="{{ old('nama_kebun') }}" placeholder="Contoh: Kebun Sawit Sejahtera">
                    @error('nama_kebun') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Lokasi</label>
                    <input type="text" name="lokasi" class="form-input w-full" value="{{ old('lokasi') }}" placeholder="Contoh: Kec. Kampar Kiri, Riau">
                    @error('lokasi') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="form-textarea w-full" placeholder="Catatan tambahan mengenai kebun (opsional)">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-[var(--card-border)]">
                    <a href="{{ route('kebun.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">Batal</a>
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
