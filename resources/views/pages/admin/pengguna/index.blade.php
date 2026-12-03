<x-app-layout>
    <x-slot name="header">
        <div class="sm:flex sm:justify-between sm:items-center">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[var(--text-primary)] leading-tight">
                    {{ __('Kelola Pengguna') }}
                </h2>
                <p class="text-sm text-[var(--text-secondary)] mt-0.5">Pantau daftar akun dan kelola status aktif/nonaktif pengguna sistem.</p>
            </div>
            <div class="mt-3 sm:mt-0">
                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 border border-[var(--card-border)]">
                    Total: {{ $penggunas->count() }} Pengguna
                </span>
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 w-full max-w-9xl mx-auto space-y-5">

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

        <div class="bg-[var(--card-bg)] shadow-xs rounded-xl border border-[var(--card-border)]">
            <header class="px-5 py-4 border-b border-[var(--card-border)] flex items-center justify-between">
                <h3 class="text-base font-semibold text-[var(--text-primary)]">Daftar Akun Pengguna</h3>
            </header>

            <div class="p-3">
                <div class="overflow-x-auto">
                    <table class="table-auto w-full text-sm text-left text-[var(--text-secondary)]">
                        <thead class="text-xs uppercase text-[var(--text-secondary)] bg-[#F3F5F2] dark:bg-white/5">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Nama</th>
                                <th class="px-5 py-3 font-semibold">Username</th>
                                <th class="px-5 py-3 font-semibold">Role</th>
                                <th class="px-5 py-3 font-semibold">Status Akun</th>
                                <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--card-border)]">
                            @forelse ($penggunas as $user)
                                @php
                                    $initials = collect(explode(' ', trim($user->nama ?: $user->username)))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
                                    $roleClass = match($user->role) {
                                        'admin' => 'bg-[#DFECEE] text-[#224E55] dark:bg-[#356F78]/20 dark:text-[#92bec5]',
                                        'pemilik' => 'bg-[#F7EBD9] text-[#9A5F14] dark:bg-[#C88228]/20 dark:text-[#e3bc82]',
                                        default => 'bg-[#E1EDE6] text-[#285238] dark:bg-[#3A6B4C]/20 dark:text-[#9bc2aa]',
                                    };
                                @endphp
                                <tr class="hover:bg-[#F3F5F2]/60 dark:hover:bg-white/5">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-[var(--role-badge-bg)] text-[var(--role-badge-text)] dark:bg-sawit-500/20 dark:text-sawit-200 flex items-center justify-center text-xs font-bold uppercase shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <span class="font-medium text-[var(--text-primary)]">{{ $user->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-[var(--text-secondary)] font-mono text-xs">{{ $user->username }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase {{ $roleClass }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase {{ $user->status_akun === 'aktif' ? 'bg-[#E1EDE6] text-[#285238] dark:bg-[#3A6B4C]/20 dark:text-[#9bc2aa]' : 'bg-[#F3F5F2] dark:bg-white/10 text-[var(--text-secondary)]' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $user->status_akun === 'aktif' ? 'bg-[#3A6B4C]' : 'bg-[#5E6E64]' }}"></span>
                                            {{ $user->status_akun }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form action="{{ route('admin.pengguna.toggle-status', $user->id_pengguna) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            @if($user->id_pengguna !== auth()->user()->id_pengguna)
                                                <button type="submit" class="btn btn-sm {{ $user->status_akun === 'aktif' ? 'bg-red-600/10 hover:bg-red-600/20 text-red-700 dark:text-red-400 border-red-500/20' : 'bg-sawit-600 hover:bg-sawit-700 text-white' }}">
                                                    {{ $user->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            @else
                                                <span class="text-xs text-[var(--text-secondary)] italic">(Akun Anda)</span>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-[var(--text-secondary)]">Belum ada data pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
