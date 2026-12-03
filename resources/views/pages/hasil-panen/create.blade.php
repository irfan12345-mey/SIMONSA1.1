<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Catat Hasil Panen Baru') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Pilih pemilik kebun yang sedang Anda kerjakan terlebih dahulu agar pencatatan tepat sasaran.</p>
            </div>
            <a href="{{ route('hasil-panen.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-3xl mx-auto space-y-5">
        @if(!$hasApprovedKebun)
            <div class="bg-[#F7EBD9]/75 dark:bg-amber-600/12 border border-[#C88228]/35 rounded-xl p-5 text-sm text-[#9A5F14] dark:text-amber-300 space-y-3">
                <div class="font-bold">Belum Bisa Menginput Data Panen</div>
                <p class="text-[var(--text-secondary)]">
                    Anda belum mendapatkan persetujuan dari Pemilik Kebun. Untuk keamanan penginputan data panen, silakan ajukan terlebih dahulu pemilik kebun tempat Anda bekerja di menu <strong>Data Kebun</strong> dan tunggu hingga pemilik menyetujuinya.
                    @if(($pendingCount ?? 0) > 0)
                        <span class="block mt-1 font-medium text-[#9A5F14] dark:text-amber-300">Saat ini ada {{ $pendingCount }} pengajuan yang masih menunggu konfirmasi pemilik kebun.</span>
                    @endif
                </p>
                <div>
                    <a href="{{ route('kebun.index') }}" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white">
                        Buka Menu Data Kebun &rarr;
                    </a>
                </div>
            </div>
        @endif

        @php
            $initialPemilikId = old('id_pemilik', $activePemilikId ?? ($approvedPemiliks->count() === 1 ? $approvedPemiliks->first()->id_pengguna : ''));
            $initialBlokId = old('id_blok', '');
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
            <form action="{{ route('hasil-panen.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">
                        Saat Ini Bekerja pada Pemilik Kebun <span class="text-red-500">*</span>
                    </label>
                    @if($approvedPemiliks->count() === 1)
                        @php $singlePemilik = $approvedPemiliks->first(); @endphp
                        <input type="hidden" name="id_pemilik" value="{{ $singlePemilik->id_pengguna }}">
                        <div class="px-3.5 py-2.5 rounded-lg bg-[#E1EDE6]/70 dark:bg-sawit-500/15 border border-sawit-500/25 text-sm font-medium text-[#285238] dark:text-sawit-200 flex items-center justify-between">
                            <span>{{ $singlePemilik->nama }} ({{ '@' . $singlePemilik->username }})</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-[var(--role-badge-bg)] text-[var(--role-badge-text)]">Disetujui</span>
                        </div>
                    @else
                        <select name="id_pemilik" x-model="selectedPemilik" @change="selectedBlok = ''" class="form-select w-full" required @disabled(!$hasApprovedKebun)>
                            <option value="">Pilih Pemilik Kebun Saat Ini</option>
                            @foreach($approvedPemiliks as $pemilik)
                                <option value="{{ $pemilik->id_pengguna }}">
                                    {{ $pemilik->nama }} 
                                </option>
                            @endforeach
                        </select>
                        @if($approvedPemiliks->count() > 1)
                            <p class="text-xs text-[var(--text-secondary)] mt-1">
                                Anda bekerja di {{ $approvedPemiliks->count() }} pemilik kebun. Pilihan ini memastikan blok yang muncul hanya milik pemilik tersebut.
                            </p>
                        @endif
                    @endif
                    @error('id_pemilik') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Pilih Blok Kebun <span class="text-red-500">*</span></label>
                    <select name="id_blok" x-model="selectedBlok" class="form-select w-full" required :disabled="!selectedPemilik || availableBloks.length === 0">
                        <option value="" x-text="!selectedPemilik ? '-- Pilih Pemilik Kebun Terlebih Dahulu --' : (availableBloks.length === 0 ? '-- Belum Ada Blok pada Kebun Pemilik Ini --' : '-- Pilih Blok --')"></option>
                        <template x-for="b in availableBloks" :key="b.id_blok">
                            <option :value="b.id_blok" x-text="b.label" :selected="String(b.id_blok) === String(selectedBlok)"></option>
                        </template>
                    </select>
                    <template x-if="selectedPemilik && availableBloks.length === 0">
                        <p class="text-xs text-[#9A5F14] dark:text-amber-400 mt-1">
                            Pemilik kebun yang dipilih belum memiliki data blok pada kebun yang disetujui untuk Anda.
                        </p>
                    </template>
                    @error('id_blok') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Tanggal Panen <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_panen" class="form-input w-full" required value="{{ old('tanggal_panen', date('Y-m-d')) }}" :disabled="!selectedPemilik || availableBloks.length === 0">
                        @error('tanggal_panen') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Berat TBS (Kg) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="berat_tbs_kg" class="form-input w-full" required value="{{ old('berat_tbs_kg') }}" placeholder="Contoh: 1500.50" :disabled="!selectedPemilik || availableBloks.length === 0">
                        @error('berat_tbs_kg') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="3" class="form-textarea w-full" placeholder="Catatan kondisi panen atau keterangan tambahan..." :disabled="!selectedPemilik || availableBloks.length === 0">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-[var(--card-border)]">
                    <a href="{{ route('hasil-panen.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">Batal</a>
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white disabled:opacity-50 disabled:cursor-not-allowed" :disabled="!selectedPemilik || availableBloks.length === 0">Simpan Catatan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
