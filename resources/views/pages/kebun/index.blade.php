<x-app-layout>
    <x-slot name="header">
        <div class="sm:flex sm:justify-between sm:items-center">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ $isPetugas ? __('Data Kebun & Penempatan Kerja') : __('Data Kebun') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">
                    @if($isPetugas)
                        Pilih pemilik kebun tempat Anda bekerja dan tunggu persetujuan sebelum mencatat hasil panen.
                    @else
                        Kelola daftar kebun kelapa sawit beserta lokasi dan keterangannya.
                    @endif
                </p>
            </div>
            @if(!$isAdmin && !$isPetugas)
            <div class="mt-3 sm:mt-0 flex flex-wrap gap-2">
                <a href="{{ route('pemilik.petugas.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                    Petugas Kebun
                    @if(($pendingPetugasCount ?? 0) > 0)
                        <span class="ml-2 px-1.5 py-0.5 text-xs font-bold rounded-full bg-[var(--role-badge-bg)] text-[var(--role-badge-text)]">{{ $pendingPetugasCount }}</span>
                    @endif
                </a>
                <a href="{{ route('kebun.create') }}" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">
                    + Tambah Kebun
                </a>
            </div>
            @endif
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-6">

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#E1EDE6] dark:bg-[#3A6B4C]/20 border border-[#3A6B4C]/30 text-[#285238] dark:text-[#9bc2aa] text-sm">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="hover:opacity-75">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-red-600/12 border border-red-500/30 text-red-700 dark:text-red-300 text-sm">
                <span>{{ session('error') }}</span>
                <button type="button" @click="show = false" class="hover:opacity-75">&times;</button>
            </div>
        @endif

        @if ($isPetugas)
            <x-petugas.pemilik-switcher />

            @php
                $pemilikKebunMap = $pemiliks->mapWithKeys(function ($p) {
                    return [
                        $p->id_pengguna => $p->kebun->map(fn($k) => [
                            'id_kebun' => $k->id_kebun,
                            'nama_kebun' => $k->nama_kebun,
                            'lokasi' => $k->lokasi,
                        ])->values(),
                    ];
                });
            @endphp

            <!-- Form Pengajuan Bekerja Pada Pemilik Kebun -->
            <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]"
                 x-data="{
                    selectedPemilik: '{{ old('id_pemilik', '') }}',
                    selectedKebun: '{{ old('id_kebun', '') }}',
                    kebunMap: {{ Js::from($pemilikKebunMap) }},
                    get availableKebuns() {
                        return this.kebunMap[this.selectedPemilik] || [];
                    }
                 }">
                <header class="px-5 py-4 border-b border-[var(--card-border)]">
                    <h3 class="text-base font-semibold text-[var(--text-primary)]">Ajukan Penempatan Kerja ke Pemilik Kebun</h3>
                    <p class="text-xs text-[var(--text-secondary)] mt-0.5">Pilih pemilik kebun tempat Anda bekerja. Penginputan hasil panen akan aktif setelah pemilik menerima pengajuan Anda.</p>
                </header>

                <div class="p-5">
                    <form action="{{ route('petugas-kebun.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        @csrf
                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">
                                Pemilik Kebun <span class="text-red-500">*</span>
                            </label>
                            <select name="id_pemilik" x-model="selectedPemilik" @change="selectedKebun = ''" class="form-select w-full" required>
                                <option value="">Pilih Pemilik Kebun</option>
                                @foreach($pemiliks as $pemilik)
                                    <option value="{{ $pemilik->id_pengguna }}">
                                        {{ $pemilik->nama }} — {{ $pemilik->kebun->count() }} kebun
                                    </option>
                                @endforeach
                            </select>
                            @error('id_pemilik') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">
                                Kebun Spesifik (Opsional)
                            </label>
                            <select name="id_kebun" x-model="selectedKebun" class="form-select w-full" :disabled="!selectedPemilik">
                                <option value="">Semua Kebun Milik Pemilik Ini</option>
                                <template x-for="k in availableKebuns" :key="k.id_kebun">
                                    <option :value="k.id_kebun" x-text="k.nama_kebun + (k.lokasi ? ' (' + k.lokasi + ')' : '')"></option>
                                </template>
                            </select>
                            @error('id_kebun') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)] mb-1.5">
                                Catatan untuk Pemilik (Opsional)
                            </label>
                            <input type="text" name="catatan_petugas" class="form-input w-full" value="{{ old('catatan_petugas') }}" placeholder="Contoh: Petugas panen area selatan">
                            @error('catatan_petugas') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-12 flex justify-end">
                            <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white" @disabled($pemiliks->isEmpty())>
                                Kirim Pengajuan Kerja
                            </button>
                        </div>
                    </form>

                    @if($pemiliks->isEmpty())
                        <p class="mt-3 text-xs text-[#9A5F14] dark:text-amber-400">Belum ada akun pemilik kebun yang aktif saat ini.</p>
                    @endif
                </div>
            </div>

            <!-- Riwayat & Status Pengajuan Petugas -->
            <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]">
                <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between">
                    <h3 class="text-base font-semibold text-[var(--text-primary)]">Status Pengajuan Penempatan Anda</h3>
                    <span class="text-xs text-[var(--text-secondary)]">{{ $riwayatPengajuan->count() }} pengajuan</span>
                </header>
                <div class="p-3">
                    <div class="overflow-x-auto">
                        <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                            <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Pemilik Kebun</th>
                                    <th class="px-5 py-3 font-semibold">Kebun</th>
                                    <th class="px-5 py-3 font-semibold">Status</th>
                                    <th class="px-5 py-3 font-semibold">Keterangan</th>
                                    <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--card-border)]">
                                @forelse ($riwayatPengajuan as $pengajuan)
                                    @php
                                        $statusBadge = match($pengajuan->status) {
                                            'diterima' => 'bg-[#E1EDE6] text-[#285238] dark:bg-[#3A6B4C]/20 dark:text-[#9bc2aa]',
                                            'ditolak' => 'bg-red-600/12 text-red-700 dark:text-red-300',
                                            default => 'bg-[#F7EBD9] text-[#9A5F14] dark:bg-[#C88228]/20 dark:text-[#e3bc82]',
                                        };
                                        $statusLabel = match($pengajuan->status) {
                                            'diterima' => 'Diterima',
                                            'ditolak' => 'Ditolak',
                                            default => 'Menunggu Persetujuan',
                                        };
                                    @endphp
                                    <tr class="hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5">
                                        <td class="px-5 py-3.5 font-medium text-[var(--text-primary)]">
                                            {{ $pengajuan->pemilik->nama ?? '-' }}
                                            <span class="block text-xs text-[var(--text-secondary)] font-normal">{{ '@' . ($pengajuan->pemilik->username ?? '-') }}</span>
                                        </td>
                                        <td class="px-5 py-3.5 text-[var(--text-primary)]">
                                            {{ $pengajuan->kebun->nama_kebun ?? 'Semua Kebun Milik Pemilik' }}
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusBadge }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-xs text-[var(--text-secondary)]">
                                            @if($pengajuan->catatan_pemilik)
                                                <span class="block text-[var(--text-primary)]">Pemilik: {{ $pengajuan->catatan_pemilik }}</span>
                                            @endif
                                            @if($pengajuan->catatan_petugas)
                                                <span>Anda: {{ $pengajuan->catatan_petugas }}</span>
                                            @endif
                                            @if(!$pengajuan->catatan_pemilik && !$pengajuan->catatan_petugas)
                                                -
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <form action="{{ route('petugas-kebun.destroy', $pengajuan->id_petugas_kebun) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ $pengajuan->status === 'diterima' ? 'Yakin ingin keluar dari penugasan kebun ini?' : 'Hapus pengajuan ini?' }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-400 border-red-500/20">
                                                    {{ $pengajuan->status === 'menunggu' ? 'Batalkan' : 'Hapus' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-6 text-center text-[var(--text-secondary)]">Anda belum mengajukan penempatan ke pemilik kebun mana pun.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        @if(!$isAdmin && !$isPetugas && ($pendingPetugasCount ?? 0) > 0)
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3.5 rounded-xl bg-[#F7EBD9]/75 dark:bg-sawit-500/12 border border-sawit-500/30 text-[#9A5F14] dark:text-sawit-200 text-sm">
                <div>
                    Ada <strong>{{ $pendingPetugasCount }}</strong> petugas panen menunggu persetujuan Anda untuk dapat menginput data panen di kebun Anda.
                </div>
                <a href="{{ route('pemilik.petugas.index') }}" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white shrink-0">
                    Tinjau Pengajuan &rarr;
                </a>
            </div>
        @endif

        <!-- Daftar Kebun -->
        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-[var(--text-primary)]">
                        {{ $isPetugas ? 'Daftar Kebun yang Anda Kelola (Disetujui)' : 'Daftar Kebun' }}
                    </h3>
                    @if($isPetugas)
                        <p class="text-xs text-[var(--text-secondary)] mt-0.5">Kebun di bawah ini telah disetujui pemiliknya untuk Anda input hasil panennya.</p>
                    @endif
                </div>

                <!-- Area Pencarian -->
                <form action="/kebun" method="GET" class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <div class="relative flex-1 md:w-64">
                        <input type="text" name="search" class="form-input w-full pl-9" placeholder="Cari nama kebun atau lokasi..." value="{{ request('search') }}">
                        <svg class="w-4 h-4 text-[var(--text-secondary)] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <button type="submit" class="btn bg-sawit-600 hover:bg-sawit-700 text-white">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="/kebun" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                            Reset
                        </a>
                    @endif
                </form>
            </header>

            <div class="p-3">
                <div class="overflow-x-auto">
                    <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                        <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Nama Kebun</th>
                                <th class="px-5 py-3 font-semibold">Pemilik</th>
                                <th class="px-5 py-3 font-semibold">Lokasi</th>
                                @if($isPetugas)
                                    <th class="px-5 py-3 font-semibold text-center">Jumlah Blok</th>
                                @endif
                                <th class="px-5 py-3 font-semibold">Keterangan</th>
                                @if(!$isAdmin && !$isPetugas)
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--card-border)]">
                            @forelse ($kebuns as $kebun)
                                <tr class="hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5">
                                    <td class="px-5 py-3.5 font-semibold text-[var(--text-primary)]">{{ $kebun->nama_kebun }}</td>
                                    <td class="px-5 py-3.5 text-[var(--text-primary)]">{{ $kebun->pemilik->nama ?? '-' }}</td>
                                    <td class="px-5 py-3.5">{{ $kebun->lokasi ?? '-' }}</td>
                                    @if($isPetugas)
                                        <td class="px-5 py-3.5 text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200">
                                                {{ $kebun->blok_count ?? 0 }} Blok
                                            </span>
                                        </td>
                                    @endif
                                    <td class="px-5 py-3.5">{{ $kebun->keterangan ?? '-' }}</td>

                                    @if(!$isAdmin && !$isPetugas)
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('kebun.edit', $kebun->id_kebun) }}" class="btn btn-sm bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 border-[var(--card-border)]">
                                                Edit
                                            </a>
                                            <form action="{{ route('kebun.destroy', $kebun->id_kebun) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-400 border-red-500/20">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ ($isAdmin || $isPetugas) ? 5 : 5 }}" class="px-5 py-8 text-center text-[var(--text-secondary)]">
                                        @if($isPetugas)
                                            Belum ada kebun yang disetujui untuk Anda kelola. Ajukan penempatan ke pemilik kebun pada formulir di atas.
                                        @else
                                            Belum ada data kebun.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
