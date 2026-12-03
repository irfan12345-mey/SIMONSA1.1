@props([
    'compact' => false,
    'allowAll' => true,
])

@php
    $user = Auth::user();
@endphp

@if($user && $user->role === 'petugas')
    @php
        $approvedPemiliks = $user->approvedPemiliks();
        $activePemilikId = $user->activePemilikId();
        $activePemilik = $activePemilikId ? $approvedPemiliks->firstWhere('id_pengguna', $activePemilikId) : null;
    @endphp

    @if($approvedPemiliks->isNotEmpty())
        @if($compact)
            @if($approvedPemiliks->count() === 1)
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 border border-[var(--card-border)]">
                    Pemilik: <strong class="font-semibold">{{ $approvedPemiliks->first()->nama }}</strong>
                </span>
            @else
                <form action="{{ route('petugas.fokus-pemilik') }}" method="POST" class="hidden sm:inline-flex items-center gap-1.5">
                    @csrf
                    <label for="header-fokus-pemilik" class="text-xs font-medium text-[var(--text-secondary)]">Fokus:</label>
                    <select id="header-fokus-pemilik" name="id_pemilik" onchange="this.form.submit()" class="form-select text-xs py-1 pl-2.5 pr-7 rounded-full">
                        @if($allowAll)
                            <option value="">Semua Pemilik ({{ $approvedPemiliks->count() }})</option>
                        @endif
                        @foreach($approvedPemiliks as $p)
                            <option value="{{ $p->id_pengguna }}" {{ (int) $activePemilikId === (int) $p->id_pengguna ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        @else
            @if($approvedPemiliks->count() > 1)
                <div class="rounded-xl p-4 border {{ $activePemilik ? 'bg-[#E1EDE6]/75 dark:bg-sawit-500/12 border-sawit-500/30' : 'bg-[#F7EBD9]/80 dark:bg-amber-600/12 border-[#C88228]/35' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-sm">
                        @if($activePemilik)
                            <div class="font-semibold text-[#285238] dark:text-sawit-200">
                                Sedang Fokus pada Pemilik Kebun: {{ $activePemilik->nama }}
                            </div>
                            <p class="text-xs text-[var(--text-secondary)] mt-0.5">
                                Data yang ditampilkan dan form pencatatan panen saat ini difokuskan hanya pada kebun milik {{ $activePemilik->nama }}.
                            </p>
                        @else
                            <div class="font-semibold text-[#9A5F14] dark:text-amber-300">
                                Anda Terdaftar di {{ $approvedPemiliks->count() }} Pemilik Kebun
                            </div>
                            <p class="text-xs text-[var(--text-secondary)] mt-0.5">
                                Pilih satu pemilik kebun yang sedang Anda kerjakan saat ini agar data dan pencatatan panen tidak tercampur.
                            </p>
                        @endif
                    </div>

                    <form action="{{ route('petugas.fokus-pemilik') }}" method="POST" class="flex items-center gap-2 shrink-0">
                        @csrf
                        <select name="id_pemilik" onchange="this.form.submit()" class="form-select text-sm py-1.5 min-w-[210px]">
                            @if($allowAll)
                                <option value="">Tampilkan Semua Pemilik</option>
                            @endif
                            @foreach($approvedPemiliks as $p)
                                <option value="{{ $p->id_pengguna }}" {{ (int) $activePemilikId === (int) $p->id_pengguna ? 'selected' : '' }}>
                                    {{ $p->nama }} 
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @elseif($approvedPemiliks->count() === 1)
                <div class="bg-[#E1EDE6]/70 dark:bg-sawit-500/12 border border-sawit-500/25 rounded-xl px-4 py-3 flex items-center justify-between gap-3 text-sm text-[#285238] dark:text-sawit-200">
                    <div>
                        <span class="font-semibold">Pemilik Kebun Aktif:</span>
                        <span class="ml-1">{{ $approvedPemiliks->first()->nama }} ({{ '@' . $approvedPemiliks->first()->username }})</span>
                    </div>
                </div>
            @endif
        @endif
    @endif
@endif
