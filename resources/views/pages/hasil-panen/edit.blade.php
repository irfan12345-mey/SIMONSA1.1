<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Edit Catatan Hasil Panen') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Perbarui catatan hasil panen sesuai pemilik kebun dan blok yang disetujui.</p>
            </div>
            <a href="{{ route('hasil-panen.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-3xl mx-auto space-y-5">
        @if($approvedPemiliks->isEmpty())
            <div class="bg-[#F7EBD9]/75 dark:bg-amber-600/12 border border-[#C88228]/35 rounded-xl p-5 text-sm text-[#9A5F14] dark:text-amber-300">
                Anda saat ini tidak memiliki akses kebun yang disetujui untuk memperbarui data panen. Silakan periksa status penempatan di menu <a href="{{ route('kebun.index') }}" class="underline font-semibold">Data Kebun</a>.
            </div>
        @endif

        @php
            $initialPemilikId = old('id_pemilik', $recordPemilikId ?? '');
            $initialBlokId = old('id_blok', $hasilPanen->id_blok);
        @endphp

        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)] p-6"
             x-data="{
                selectedPemilik: '{{ $initialPemilikId }}',
                selectedBlok: '{{ $initialBlokId }}',
                blokMap: {{ Js::from($pemilikBlokMap) }},
                get availableBloks() {
                    return this.blokMap[String(this.selectedPemilik)] || [];
                }
             }">
            <form action="{{ route('hasil-panen.update', $hasilPanen->id_hasil) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Pemilik Kebun <span class="text-red-500">*</span></label>
                    <select name="id_pemilik" x-model="selectedPemilik" @change="selectedBlok = ''" class="form-select w-full" required @disabled($approvedPemiliks->isEmpty())>
                        <option value="">Pilih Pemilik Kebun</option>
                        @foreach($approvedPemiliks as $pemilik)
                            <option value="{{ $pemilik->id_pengguna }}">
                                {{ $pemilik->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pemilik') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Pilih Blok Kebun <span class="text-red-500">*</span></label>
                    <select name="id_blok" x-model="selectedBlok" class="form-select w-full" required :disabled="!selectedPemilik || availableBloks.length === 0">
                        <option value="">-- Pilih Blok --</option>
                        <template x-for="b in availableBloks" :key="b.id_blok">
                            <option :value="b.id_blok" x-text="b.label" :selected="String(b.id_blok) === String(selectedBlok)"></option>
                        </template>
                    </select>
                    @error('id_blok') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Tanggal Panen <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_panen" class="form-input w-full" required value="{{ old('tanggal_panen', $hasilPanen->tanggal_panen) }}">
                        @error('tanggal_panen') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Berat TBS (Kg) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="berat_tbs_kg" class="form-input w-full" required value="{{ old('berat_tbs_kg', $hasilPanen->berat_tbs_kg) }}">
                        @error('berat_tbs_kg') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="3" class="form-textarea w-full">{{ old('keterangan', $hasilPanen->keterangan) }}</textarea>
                    @error('keterangan') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-[var(--card-border)]">
                    <a href="{{ route('hasil-panen.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">Batal</a>
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white disabled:opacity-50 disabled:cursor-not-allowed" :disabled="!selectedPemilik || availableBloks.length === 0">Update Catatan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
