<x-app-layout>
    <x-slot name="header">
        <div class="sm:flex sm:justify-between sm:items-center">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Persetujuan & Petugas Kebun') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Verifikasi petugas panen yang mengajukan bekerja di kebun Anda untuk keamanan pencatatan hasil panen.</p>
            </div>
            <div class="mt-3 sm:mt-0">
                <a href="{{ route('kebun.index') }}" class="btn bg-[var(--card-bg)] border-[var(--card-border)] hover:border-sawit-400 text-[var(--text-primary)]">
                    ⬅ Data Kebun
                </a>
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-6">

        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#E1EDE6] dark:bg-[#3A6B4C]/20 border border-[#3A6B4C]/30 text-[#285238] dark:text-[#9bc2aa] text-sm">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="hover:opacity-75">&times;</button>
            </div>
        @endif

        @php
            $countMenunggu = $pengajuans->where('status', 'menunggu')->count();
            $countDiterima = $pengajuans->where('status', 'diterima')->count();
            $countDitolak = $pengajuans->where('status', 'ditolak')->count();
        @endphp

        <!-- Ringkasan Status Petugas -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[var(--card-bg)] shadow-xs rounded-xl p-4 border border-[var(--card-border)] border-l-4 border-l-[#C88228]">
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)]">Menunggu Persetujuan</div>
                <div class="text-2xl font-bold text-[#9A5F14] dark:text-sawit-300 mt-1">{{ $countMenunggu }}</div>
            </div>
            <div class="bg-[var(--card-bg)] shadow-xs rounded-xl p-4 border border-[var(--card-border)] border-l-4 border-l-[#3A6B4C]">
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)]">Petugas Diterima</div>
                <div class="text-2xl font-bold text-[#285238] dark:text-[#9bc2aa] mt-1">{{ $countDiterima }}</div>
            </div>
            <div class="bg-[var(--card-bg)] shadow-xs rounded-xl p-4 border border-[var(--card-border)] border-l-4 border-l-red-600">
                <div class="text-xs font-semibold uppercase tracking-wider text-[var(--text-secondary)]">Ditolak</div>
                <div class="text-2xl font-bold text-red-700 dark:text-red-400 mt-1">{{ $countDitolak }}</div>
            </div>
        </div>

        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between">
                <h3 class="text-base font-semibold text-[var(--text-primary)]">Daftar Pengajuan & Petugas Panen</h3>
                <span class="text-xs text-[var(--text-secondary)]">Total: {{ $pengajuans->count() }}</span>
            </header>

            <div class="p-3">
                <div class="overflow-x-auto">
                    <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                        <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Petugas</th>
                                <th class="px-5 py-3 font-semibold">Kebun Dikelola</th>
                                <th class="px-5 py-3 font-semibold">Catatan</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--card-border)]">
                            @forelse ($pengajuans as $item)
                                @php
                                    $statusBadge = match($item->status) {
                                        'diterima' => 'bg-[#E1EDE6] text-[#285238] dark:bg-[#3A6B4C]/20 dark:text-[#9bc2aa]',
                                        'ditolak' => 'bg-red-600/12 text-red-700 dark:text-red-300',
                                        default => 'bg-[#F7EBD9] text-[#9A5F14] dark:bg-[#C88228]/20 dark:text-[#e3bc82]',
                                    };
                                    $statusLabel = match($item->status) {
                                        'diterima' => 'Diterima',
                                        'ditolak' => 'Ditolak',
                                        default => 'Menunggu',
                                    };
                                @endphp
                                <tr class="hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5 align-top">
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-[var(--text-primary)]">{{ $item->petugas->nama ?? '-' }}</div>
                                        <div class="text-xs text-[var(--text-secondary)]">{{ '@' . ($item->petugas->username ?? '-') }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-[var(--text-primary)]">
                                        {{ $item->kebun->nama_kebun ?? 'Semua Kebun Milik Anda' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-[var(--text-secondary)] max-w-xs">
                                        @if($item->catatan_petugas)
                                            <span class="block">Petugas: {{ $item->catatan_petugas }}</span>
                                        @endif
                                        @if($item->catatan_pemilik)
                                            <span class="block text-[var(--text-primary)] mt-0.5">Catatan Anda: {{ $item->catatan_pemilik }}</span>
                                        @endif
                                        @if(!$item->catatan_petugas && !$item->catatan_pemilik)
                                            -
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusBadge }}">
                                            {{ $statusLabel }}
                                        </span>
                                        @if($item->approved_at)
                                            <span class="block text-[11px] text-[var(--text-secondary)] mt-1">{{ $item->approved_at->format('d M Y') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        @if($item->status !== 'diterima')
                                            <div class="flex flex-col items-end gap-2">
                                                <form action="{{ route('pemilik.petugas.approve', $item->id_petugas_kebun) }}" method="POST" class="flex flex-wrap items-center justify-end gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="id_kebun" class="form-select text-xs py-1.5 w-44">
                                                        <option value="">Semua Kebun Anda</option>
                                                        @foreach($kebuns as $kebun)
                                                            <option value="{{ $kebun->id_kebun }}" {{ $item->id_kebun == $kebun->id_kebun ? 'selected' : '' }}>
                                                                {{ $kebun->nama_kebun }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="btn btn-sm bg-sawit-600 hover:bg-sawit-700 text-white">
                                                        Terima
                                                    </button>
                                                </form>

                                                <div class="flex items-center gap-2">
                                                    @if($item->status === 'menunggu')
                                                        <form action="{{ route('pemilik.petugas.reject', $item->id_petugas_kebun) }}" method="POST" class="inline-flex items-center gap-1.5">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="text" name="catatan_pemilik" class="form-input text-xs py-1 w-36" placeholder="Alasan (opsional)">
                                                            <button type="submit" class="btn btn-sm bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-400 border-red-500/20">
                                                                Tolak
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('petugas-kebun.destroy', $item->id_petugas_kebun) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus riwayat pengajuan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm bg-[#F3F5F2] dark:bg-white/10 text-[var(--text-secondary)] hover:bg-[#DCE2DA]">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <form action="{{ route('petugas-kebun.destroy', $item->id_petugas_kebun) }}" method="POST" class="inline-block" onsubmit="return confirm('Cabut akses petugas ini dari kebun Anda?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-400 border-red-500/20">
                                                    Cabut Akses
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-[var(--text-secondary)]">Belum ada petugas panen yang mengajukan bekerja di kebun Anda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
